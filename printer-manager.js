// Printer Service Class
class PrinterService {
    constructor() {
        this.ws = null;
        this.isConnected = false;
        this.printers = [];
        this.lastError = '';
        this.reconnectTimeout = null;
        
        this.connect();
    }

    connect() {
        if (this.ws) {
            this.ws.close();
        }

        this.ws = new WebSocket('ws://localhost:8081/ws');

        this.ws.onopen = () => {
            this.isConnected = true;
            this.updateConnectionStatus(true);
            console.log('Connected to printer service');
        };

        this.ws.onmessage = (event) => {
            const message = JSON.parse(event.data);
            this.handleMessage(message);
        };

        this.ws.onclose = () => {
            this.isConnected = false;
            this.updateConnectionStatus(false);
            console.log('Disconnected from printer service');
            
            // Auto-reconnect after 3 seconds
            this.reconnectTimeout = setTimeout(() => {
                if (!this.isConnected) {
                    this.connect();
                }
            }, 3000);
        };

        this.ws.onerror = (error) => {
            console.error('WebSocket error:', error);
            this.showError('Connection failed - WebSocket service not running on localhost:8081');
        };
    }

    handleMessage(message) {
        switch (message.type) {
            case 'printers_list':
                this.printers = message.payload;
                this.updatePrintersList();
                break;
            case 'print_success':
                console.log('Print job completed:', message.payload.jobId);
                alert('Print job completed successfully!');
                break;
            case 'raw_escpos_print_success':
                console.log('ESC/POS print completed:', message.payload.jobId);
                alert('Receipt printed successfully!');
                break;
            case 'error':
                this.showError(message.payload.message);
                console.error('Printer error:', message.payload.message);
                break;
        }
    }

    sendMessage(message) {
        if (this.ws && this.ws.readyState === WebSocket.OPEN) {
            this.ws.send(JSON.stringify(message));
        } else {
            this.showError('Not connected to printer service');
        }
    }

    getPrinters() {
        this.sendMessage({ type: 'get_printers' });
    }

    printText(printerName, content) {
        const jobId = 'text_' + Date.now();
        this.sendMessage({
            type: 'print',
            payload: {
                printerName,
                content,
                jobId
            }
        });
        return jobId;
    }

    printReceipt(printerName, receiptData) {
        const escPosCommands = this.generateReceiptESCPOS(receiptData);
        const jobId = 'receipt_' + Date.now();
        
        this.sendMessage({
            type: 'print_raw_escpos',
            payload: {
                printerName,
                jobId,
                rawData: escPosCommands
            }
        });
        return jobId;
    }

    generateReceiptESCPOS(data) {
        const ESC_POS = {
            INIT: '\x1b@',
            BOLD_ON: '\x1bE\x01',
            BOLD_OFF: '\x1bE\x00',
            ALIGN_LEFT: '\x1ba\x00',
            ALIGN_CENTER: '\x1ba\x01',
            SIZE_NORMAL: '\x1d!\x00',
            SIZE_DOUBLE_HEIGHT: '\x1d!\x01',
            SIZE_DOUBLE_WIDTH: '\x1d!\x10',
            FONT_A: '\x1bM\x00',
            LINE_FEED: '\n',
            CUT_PAPER: '\x1dV\x41\x00',
            PAPER_WIDTH: 48
        };

        let escpos = '';
        const width = ESC_POS.PAPER_WIDTH;
        const separator = '-'.repeat(width);

        // Initialize
        escpos += ESC_POS.INIT;
        escpos += ESC_POS.FONT_A;

        // Header
        escpos += ESC_POS.ALIGN_CENTER;
        escpos += ESC_POS.BOLD_ON;
        escpos += ESC_POS.SIZE_DOUBLE_HEIGHT;
        escpos += (data.businessName || 'RESTAURANT RECEIPT');
        escpos += ESC_POS.LINE_FEED;
        escpos += ESC_POS.SIZE_NORMAL;
        escpos += ESC_POS.BOLD_OFF;
        escpos += ESC_POS.LINE_FEED;

        // Business details
        if (data.address) {
            escpos += data.address + ESC_POS.LINE_FEED;
        }
        if (data.phone) {
            escpos += 'Phone: ' + data.phone + ESC_POS.LINE_FEED;
        }
        escpos += ESC_POS.LINE_FEED;

        // Invoice details
        escpos += ESC_POS.ALIGN_LEFT;
        escpos += separator + ESC_POS.LINE_FEED;
        escpos += `Invoice: ${data.invoiceCode || 'N/A'}` + ESC_POS.LINE_FEED;
        escpos += `Table: ${data.tableNumber || 'N/A'}` + ESC_POS.LINE_FEED;
        escpos += `Date: ${data.date || new Date().toLocaleString()}` + ESC_POS.LINE_FEED;
        escpos += separator + ESC_POS.LINE_FEED;

        // Items header
        escpos += ESC_POS.BOLD_ON;
        escpos += 'ITEM                        QTY  PRICE';
        escpos += ESC_POS.LINE_FEED;
        escpos += ESC_POS.BOLD_OFF;
        escpos += separator + ESC_POS.LINE_FEED;

        // Items
        data.items?.forEach((item, index) => {
            let itemName = item.name;
            if (itemName.length > 26) {
                itemName = itemName.substring(0, 23) + '...';
            }
            
            const line = `${(index + 1).toString().padStart(2, '0')}. ${itemName.padEnd(24, ' ')} ${item.quantity.toString().padStart(2, ' ')} ${item.price.toFixed(2).padStart(6, ' ')}`;
            escpos += line + ESC_POS.LINE_FEED;
        });

        // Totals
        escpos += separator + ESC_POS.LINE_FEED;
        if (data.subtotal) {
            escpos += `Subtotal:${('$' + data.subtotal.toFixed(2)).padStart(width - 9, ' ')}` + ESC_POS.LINE_FEED;
        }
        if (data.discount) {
            escpos += `Discount:${('$' + data.discount).padStart(width - 9, ' ')}` + ESC_POS.LINE_FEED;
        }
        if (data.tax) {
            escpos += `Tax:${('$' + data.tax.toFixed(2)).padStart(width - 4, ' ')}` + ESC_POS.LINE_FEED;
        }
        escpos += separator + ESC_POS.LINE_FEED;

        // Grand total
        escpos += ESC_POS.BOLD_ON;
        const totalText = `TOTAL: $${data.total?.toFixed(2) || '0.00'}`;
        escpos += ESC_POS.ALIGN_CENTER;
        escpos += ESC_POS.SIZE_DOUBLE_WIDTH;
        escpos += totalText + ESC_POS.LINE_FEED;
        escpos += ESC_POS.SIZE_NORMAL;
        escpos += ESC_POS.BOLD_OFF;
        escpos += ESC_POS.ALIGN_LEFT;

        // Payment info
        escpos += separator + ESC_POS.LINE_FEED;
        if (data.cashPaid) {
            escpos += `Cash Paid:${('$' + data.cashPaid).padStart(width - 10, ' ')}` + ESC_POS.LINE_FEED;
        }
        if (data.change !== undefined) {
            escpos += `Change:${('$' + data.change.toFixed(2)).padStart(width - 7, ' ')}` + ESC_POS.LINE_FREQ;
        }
        escpos += ESC_POS.LINE_FEED;

        // Footer
        escpos += ESC_POS.ALIGN_CENTER;
        escpos += separator + ESC_POS.LINE_FEED;
        escpos += ESC_POS.BOLD_ON;
        escpos += '★ THANK YOU FOR VISITING! ★' + ESC_POS.LINE_FEED;
        escpos += ESC_POS.BOLD_OFF;
        escpos += 'Please visit us again soon!' + ESC_POS.LINE_FEED;
        escpos += separator + ESC_POS.LINE_FEED;
        escpos += ESC_POS.LINE_FEED;
        escpos += 'Customer Copy' + ESC_POS.LINE_FEED;
        escpos += ESC_POS.LINE_FEED;

        // Cut paper
        escpos += ESC_POS.CUT_PAPER;

        return escpos;
    }

    updateConnectionStatus(connected) {
        const indicator = document.getElementById('statusIndicator');
        const refreshBtn = document.getElementById('refreshBtn');
        const printBtn = document.getElementById('printBtn');
        
        if (connected) {
            indicator.textContent = '🟢 Connected';
            indicator.className = 'status-indicator connected';
            refreshBtn.disabled = false;
            printBtn.disabled = false;
        } else {
            indicator.textContent = '🔴 Disconnected';
            indicator.className = 'status-indicator disconnected';
            refreshBtn.disabled = true;
            printBtn.disabled = true;
        }
    }

    updatePrintersList() {
        const container = document.getElementById('printersList');
        const select = document.getElementById('selectedPrinter');
        
        if (this.printers.length === 0) {
            container.innerHTML = '<div class="no-printers">No printers found. Click "Refresh Printers" to search.</div>';
            select.innerHTML = '<option value="">Select Printer</option>';
            return;
        }

        container.innerHTML = '';
        select.innerHTML = '<option value="">Select Printer</option>';

        this.printers.forEach(printer => {
            // Add to list
            const item = document.createElement('div');
            item.className = 'printer-item';
            item.innerHTML = `
                <div class="printer-info">
                    <strong>${printer.name}</strong>
                    <span class="status">${printer.status}</span>
                    ${printer.default ? '<span class="default-badge">Default</span>' : ''}
                </div>
                <div class="printer-actions">
                    <button onclick="testPrint('${printer.name}')">Test Print</button>
                    <button onclick="printSampleReceipt('${printer.name}')">Print Sample Receipt</button>
                </div>
            `;
            container.appendChild(item);

            // Add to select
            const option = document.createElement('option');
            option.value = printer.name;
            option.textContent = printer.name;
            select.appendChild(option);
        });
    }

    showError(message) {
        this.lastError = message;
        const errorDisplay = document.getElementById('errorDisplay');
        errorDisplay.textContent = '⚠️ ' + message;
        errorDisplay.classList.add('show');
        
        setTimeout(() => {
            errorDisplay.classList.remove('show');
        }, 5000);
    }
}

// Initialize printer service
const printerService = new PrinterService();

// Items management
let items = [
    { name: 'Coffee', quantity: 2, price: 3.50 },
    { name: 'Sandwich', quantity: 1, price: 8.00 }
];

function renderItems() {
    const container = document.getElementById('itemsContainer');
    container.innerHTML = '';

    items.forEach((item, index) => {
        const row = document.createElement('div');
        row.className = 'item-row';
        row.innerHTML = `
            <input type="text" placeholder="Item name" value="${item.name}" 
                   onchange="updateItem(${index}, 'name', this.value)">
            <input type="number" min="1" value="${item.quantity}" 
                   onchange="updateItem(${index}, 'quantity', this.value)">
            <input type="number" step="0.01" min="0" value="${item.price}" 
                   onchange="updateItem(${index}, 'price', this.value)">
            <button type="button" class="danger" onclick="removeItem(${index})">Remove</button>
        `;
        container.appendChild(row);
    });

    updateTotals();
}

function addItem() {
    items.push({ name: '', quantity: 1, price: 0 });
    renderItems();
}

function removeItem(index) {
    items.splice(index, 1);
    renderItems();
}

function updateItem(index, field, value) {
    if (field === 'quantity') {
        items[index][field] = parseInt(value) || 1;
    } else if (field === 'price') {
        items[index][field] = parseFloat(value) || 0;
    } else {
        items[index][field] = value;
    }
    updateTotals();
}

function updateTotals() {
    const subtotal = items.reduce((sum, item) => sum + (item.quantity * item.price), 0);
    const tax = parseFloat(document.getElementById('tax').value) || 0;
    const total = subtotal + tax;
    const cashPaid = parseFloat(document.getElementById('cashPaid').value) || 0;
    const change = cashPaid - total;

    document.getElementById('subtotalDisplay').textContent = subtotal.toFixed(2);
    document.getElementById('totalDisplay').textContent = total.toFixed(2);
    document.getElementById('changeDisplay').textContent = change.toFixed(2);
}

function testPrint(printerName) {
    const testContent = `
TEST PRINT
==========
Printer: ${printerName}
Time: ${new Date().toLocaleString()}
This is a test print from the Printer Manager application.
    `.trim();
    
    printerService.printText(printerName, testContent);
}

function printSampleReceipt(printerName) {
    const sampleData = {
        businessName: 'Sample Restaurant',
        invoiceCode: 'SAMPLE-001',
        tableNumber: '10',
        date: new Date().toLocaleString(),
        items: [
            { name: 'Margherita Pizza', quantity: 1, price: 12.99 },
            { name: 'Caesar Salad', quantity: 1, price: 8.50 },
            { name: 'Coca Cola', quantity: 2, price: 2.50 }
        ],
        subtotal: 26.49,
        tax: 2.12,
        total: 28.61,
        cashPaid: '30.00',
        change: 1.39
    };
    
    printerService.printReceipt(printerName, sampleData);
}

function handlePrintReceipt(event) {
    event.preventDefault();

    const printerName = document.getElementById('selectedPrinter').value;
    if (!printerName) {
        alert('Please select a printer');
        return false;
    }

    const subtotal = items.reduce((sum, item) => sum + (item.quantity * item.price), 0);
    const tax = parseFloat(document.getElementById('tax').value) || 0;
    const total = subtotal + tax;
    const cashPaid = parseFloat(document.getElementById('cashPaid').value) || 0;

    const data = {
        businessName: document.getElementById('businessName').value,
        invoiceCode: document.getElementById('invoiceCode').value,
        tableNumber: document.getElementById('tableNumber').value,
        date: new Date().toLocaleString(),
        items: items,
        subtotal: subtotal,
        tax: tax,
        total: total,
        cashPaid: cashPaid.toFixed(2),
        change: cashPaid - total
    };

    printerService.printReceipt(printerName, data);
    return false;
}

// Initialize
renderItems();

// Auto-load printers after connection
setTimeout(() => {
    if (printerService.isConnected) {
        printerService.getPrinters();
    }
}, 1000);