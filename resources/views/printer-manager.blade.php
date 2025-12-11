@extends('layouts.app')

@section('title', 'Printer Manager')

@section('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .printer-manager {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        h2, h3, h4 {
            margin-bottom: 15px;
            color: #333;
        }

        .connection-status {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: #f9f9f9;
        }

        .status-indicator {
            font-weight: bold;
            font-size: 16px;
        }

        .connected { color: green; }
        .disconnected { color: red; }

        .error {
            background: #fee;
            color: #c00;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            display: none;
        }

        .error.show {
            display: block;
        }

        .printers-list {
            margin-bottom: 30px;
        }

        .printer-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 10px;
            background: #fafafa;
        }

        .printer-info {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .printer-info strong {
            font-size: 16px;
        }

        .status {
            color: #666;
            font-size: 14px;
        }

        .default-badge {
            background: #007bff;
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
        }

        .printer-actions {
            display: flex;
            gap: 10px;
        }

        .no-printers {
            text-align: center;
            color: #666;
            padding: 30px;
            background: #f9f9f9;
            border-radius: 4px;
        }

        .receipt-form {
            margin-top: 30px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: #fafafa;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        .form-group input, 
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .items-section {
            margin: 20px 0;
            padding: 15px;
            background: white;
            border-radius: 4px;
        }

        .item-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 10px;
            margin-bottom: 10px;
            align-items: center;
        }

        .totals-section {
            margin: 20px 0;
            padding: 15px;
            background: white;
            border-radius: 4px;
        }

        button {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.3s;
        }

        button:hover {
            background: #0056b3;
        }

        button:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        button.danger {
            background: #dc3545;
        }

        button.danger:hover {
            background: #c82333;
        }

        button.secondary {
            background: #6c757d;
        }

        button.secondary:hover {
            background: #5a6268;
        }

        .add-item-btn {
            margin-top: 10px;
        }
    </style>
@endpush
    <div class="printer-manager">
        <h2>Printer Manager</h2>
        
        <!-- Connection Status -->
        <div class="connection-status">
            <span id="statusIndicator" class="status-indicator disconnected">
                🔴 Disconnected
            </span>
            <button onclick="printerService.getPrinters()" id="refreshBtn" disabled>
                Refresh Printers
            </button>
        </div>

        <!-- Error Display -->
        <div id="errorDisplay" class="error"></div>

        <!-- Printers List -->
        <div class="printers-list">
            <h3>Available Printers:</h3>
            <div id="printersList">
                <div class="no-printers">
                    No printers found. Click "Refresh Printers" to search.
                </div>
            </div>
        </div>

        <!-- Receipt Form -->
        <div class="receipt-form">
            <h3>Print Custom Receipt</h3>
            <form id="receiptForm" onsubmit="return handlePrintReceipt(event)">
                <div class="form-group">
                    <label>Select Printer:</label>
                    <select id="selectedPrinter" required>
                        <option value="">Select Printer</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Business Name:</label>
                    <input type="text" id="businessName" value="My Restaurant">
                </div>

                <div class="form-group">
                    <label>Invoice Code:</label>
                    <input type="text" id="invoiceCode" value="INV-001">
                </div>

                <div class="form-group">
                    <label>Table Number:</label>
                    <input type="text" id="tableNumber" value="5">
                </div>

                <div class="items-section">
                    <h4>Items:</h4>
                    <div id="itemsContainer">
                        <!-- Items will be dynamically added here -->
                    </div>
                    <button type="button" class="add-item-btn secondary" onclick="addItem()">
                        Add Item
                    </button>
                </div>

                <div class="totals-section">
                    <div class="form-group">
                        <label>Subtotal: $<span id="subtotalDisplay">0.00</span></label>
                    </div>
                    <div class="form-group">
                        <label>Tax:</label>
                        <input type="number" id="tax" step="0.01" min="0" value="1.15" onchange="updateTotals()">
                    </div>
                    <div class="form-group">
                        <label>Cash Paid:</label>
                        <input type="number" id="cashPaid" step="0.01" min="0" value="20.00" onchange="updateTotals()">
                    </div>
                    <div class="form-group">
                        <strong>Total: $<span id="totalDisplay">0.00</span></strong>
                    </div>
                    <div class="form-group">
                        <label>Change: $<span id="changeDisplay">0.00</span></label>
                    </div>
                </div>

                <button type="submit" id="printBtn" disabled>
                    Print Receipt
                </button>
            </form>
        </div>
    </div>

    <script>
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
                    this.showError('Connection failed');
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
                    escpos += `Change:${('$' + data.change.toFixed(2)).padStart(width - 7, ' ')}` + ESC_POS.LINE_FEED;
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
This is a test print from Laravel Blade application.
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
    </script>
@endsection

@push('styles')
    <style>