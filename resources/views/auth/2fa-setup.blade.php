<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup 2FA - CareOff Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-600 to-indigo-900 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="bg-gradient-to-r from-green-600 to-emerald-600 p-8 text-white text-center">
            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-shield-alt text-3xl"></i>
            </div>
            <h1 class="text-2xl font-bold">Setup Two-Factor Authentication</h1>
            <p class="text-green-100 mt-2">Required for admin accounts</p>
        </div>
        
        <div class="p-8">
            @if($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <div class="text-center mb-6">
                <p class="text-gray-600 mb-4">Scan this QR code with your authenticator app (Google Authenticator, Authy, etc.)</p>
                <div class="bg-gray-100 p-4 rounded-lg inline-block">
                    <img src="https://chart.googleapis.com/chart?cht=qr&chs=200x200&chl={{ urlencode($qrCodeUrl) }}" 
                         alt="QR Code" class="mx-auto">
                </div>
            </div>
            
            <div class="mb-6 bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-600 mb-2">Or enter this code manually:</p>
                <code class="block text-center text-lg font-mono bg-white p-3 rounded border border-gray-200">{{ $secret }}</code>
            </div>
            
            <form action="{{ route('auth.2fa.confirm') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Verification Code</label>
                    <input type="text" id="code" name="code" required autofocus
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 text-center text-2xl tracking-widest"
                           placeholder="000000" maxlength="6" pattern="\d{6}">
                </div>
                
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white py-3 rounded-lg font-semibold hover:from-green-700 hover:to-emerald-700 transition-all">
                    <i class="fas fa-check mr-2"></i> Verify & Enable 2FA
                </button>
            </form>
        </div>
    </div>
</body>
</html>
