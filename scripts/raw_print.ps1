param(
    [Parameter(Mandatory = $true)]
    [string]$PrinterNameBase64,

    [Parameter(Mandatory = $true)]
    [string]$PayloadBase64,

    [switch]$DryRun
)

$ErrorActionPreference = 'Stop'

$printerName = [System.Text.Encoding]::UTF8.GetString([System.Convert]::FromBase64String($PrinterNameBase64))
$rawBytes = [System.Convert]::FromBase64String($PayloadBase64)

Add-Type -TypeDefinition @'
using System;
using System.Runtime.InteropServices;

public class NamduRawPrinter {
    [StructLayout(LayoutKind.Sequential, CharSet = CharSet.Unicode)]
    public class DOCINFOW {
        [MarshalAs(UnmanagedType.LPWStr)] public string pDocName;
        [MarshalAs(UnmanagedType.LPWStr)] public string pOutputFile;
        [MarshalAs(UnmanagedType.LPWStr)] public string pDataType;
    }

    [DllImport("winspool.Drv", EntryPoint = "OpenPrinterW", SetLastError = true, CharSet = CharSet.Unicode)]
    public static extern bool OpenPrinter(string szPrinter, out IntPtr hPrinter, IntPtr pd);

    [DllImport("winspool.Drv", EntryPoint = "ClosePrinter", SetLastError = true)]
    public static extern bool ClosePrinter(IntPtr hPrinter);

    [DllImport("winspool.Drv", EntryPoint = "StartDocPrinterW", SetLastError = true, CharSet = CharSet.Unicode)]
    public static extern int StartDocPrinter(IntPtr hPrinter, int level, [In, MarshalAs(UnmanagedType.LPStruct)] DOCINFOW di);

    [DllImport("winspool.Drv", EntryPoint = "EndDocPrinter", SetLastError = true)]
    public static extern bool EndDocPrinter(IntPtr hPrinter);

    [DllImport("winspool.Drv", EntryPoint = "StartPagePrinter", SetLastError = true)]
    public static extern bool StartPagePrinter(IntPtr hPrinter);

    [DllImport("winspool.Drv", EntryPoint = "EndPagePrinter", SetLastError = true)]
    public static extern bool EndPagePrinter(IntPtr hPrinter);

    [DllImport("winspool.Drv", EntryPoint = "WritePrinter", SetLastError = true)]
    public static extern bool WritePrinter(IntPtr hPrinter, IntPtr pBytes, int dwCount, out int dwWritten);

    public static string TestOpen(string szPrinterName) {
        IntPtr hPrinter = IntPtr.Zero;
        if (!OpenPrinter(szPrinterName, out hPrinter, IntPtr.Zero)) {
            return "OPEN_ERR:" + Marshal.GetLastWin32Error();
        }
        ClosePrinter(hPrinter);
        return "DRYRUN_OK";
    }

    public static string SendBytes(string szPrinterName, byte[] bytes) {
        IntPtr hPrinter = IntPtr.Zero;
        DOCINFOW di = new DOCINFOW();
        di.pDocName = "Struk Namdu Coffee";
        di.pDataType = "RAW";

        if (!OpenPrinter(szPrinterName, out hPrinter, IntPtr.Zero)) {
            return "OPEN_ERR:" + Marshal.GetLastWin32Error();
        }
        try {
            if (StartDocPrinter(hPrinter, 1, di) == 0) {
                return "STARTDOC_ERR:" + Marshal.GetLastWin32Error();
            }
            try {
                if (!StartPagePrinter(hPrinter)) {
                    return "STARTPAGE_ERR:" + Marshal.GetLastWin32Error();
                }
                try {
                    IntPtr pUnmanaged = Marshal.AllocCoTaskMem(bytes.Length);
                    try {
                        Marshal.Copy(bytes, 0, pUnmanaged, bytes.Length);
                        int written = 0;
                        if (!WritePrinter(hPrinter, pUnmanaged, bytes.Length, out written)) {
                            return "WRITE_ERR:" + Marshal.GetLastWin32Error();
                        }
                        return "PRINT_OK:" + written;
                    } finally {
                        Marshal.FreeCoTaskMem(pUnmanaged);
                    }
                } finally {
                    EndPagePrinter(hPrinter);
                }
            } finally {
                EndDocPrinter(hPrinter);
            }
        } finally {
            ClosePrinter(hPrinter);
        }
    }
}
'@

if ($DryRun) {
    $res = [NamduRawPrinter]::TestOpen($printerName)
} else {
    $res = [NamduRawPrinter]::SendBytes($printerName, $rawBytes)
}

Write-Output $res
if (-not ($res -like 'PRINT_OK:*' -or $res -eq 'DRYRUN_OK')) {
    exit 1
}
