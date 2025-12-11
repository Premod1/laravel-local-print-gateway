# Download Instructions for Windows Users

Since automatic download may not work in all environments, please follow these steps to manually download the printer service:

## Option 1: Direct Download
1. Go to: https://github.com/Premod1/printer-service/releases/latest
2. Look for `printer-service.exe` in the Assets section
3. Click to download
4. Place the file in your project directory

## Option 2: Command Line Download
Open Command Prompt or PowerShell and run:

```powershell
# Using PowerShell
Invoke-WebRequest -Uri "https://github.com/Premod1/printer-service/releases/latest/download/printer-service.exe" -OutFile "printer-service.exe"
```

```cmd
# Using curl (if available)
curl -L -o printer-service.exe https://github.com/Premod1/printer-service/releases/latest/download/printer-service.exe
```

## Option 3: Build from Source
If you have Go installed:

```bash
git clone https://github.com/Premod1/printer-service.git
cd printer-service
go build -o printer-service.exe
```

## Running the Service

Once you have `printer-service.exe`:

1. Double-click the executable, or
2. Run from command line: `./printer-service.exe`
3. The service will start on `http://localhost:8081`
4. You should see a message like "WebSocket server started on :8081"

## Verify Installation

Check if the service is running by opening:
http://localhost:8081/health

You should see: `{"status":"ok","message":"Printer service is running"}`