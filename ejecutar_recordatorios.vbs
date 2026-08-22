Set shell = CreateObject("WScript.Shell")
shell.Run "powershell.exe -ExecutionPolicy Bypass -WindowStyle Hidden -File ""C:\xampp\htdocs\eventos\recordatorios.ps1""", 0, False
