<?php include_once 'includes/header.php'; ?>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#10B981', // Verde
                        secondary: '#3B82F6', // Azul
                        darkBg: '#111827', // Gray-900 para fondo oscuro
                    }
                }
            }
        }
    </script>
    
</head>

<body class="bg-gray-50 min-h-screen flex flex-col"> 
    
    <?php include 'includes/navbar.php'; ?>
    
    <div class="flex-1 w-full content-area-wrapper pt-[64px]"> 
        
        <div class="flex-1 p-4 lg:p-8"> 
            <div class="max-w-7xl mx-auto">
                <header class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-800 border-b pb-2">Mi Perfil y Pagos</h1>
                    <p class="text-gray-600 mt-2">Administra tu información personal y revisa tu historial de transacciones.</p>
                </header>

                <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <i data-feather="user" class="w-6 h-6 mr-2 text-primary"></i>
                        Datos Personales
                    </h2>
                    <form id="profileForm" onsubmit="saveProfile(event)">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            
                            <div class="md:col-span-1 flex flex-col items-center justify-center border-r border-gray-200 md:pr-6">
                                <img id="profileImagePreview" src="http://static.photos/person/200x200/4" alt="Foto de Perfil" class="w-32 h-32 rounded-full object-cover mb-4 border-4 border-primary shadow-lg">
                                <label class="cursor-pointer bg-secondary hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                                    <i data-feather="camera" class="w-4 h-4 inline-block mr-1"></i>
                                    Cambiar Foto
                                    <input type="file" id="profilePicture" class="hidden" accept="image/*" onchange="previewImage(event)">
                                </label>
                            </div>

                            <div class="md:col-span-2 space-y-4">
                                <div>
                                    <label for="fullName" class="block text-sm font-medium text-gray-700">Nombre Completo</label>
                                    <input type="text" id="fullName" value="Martín Gutiérrez" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary p-2" required>
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">Email (No modificable)</label>
                                    <input type="email" id="email" value="martin.gutierrez@email.com" class="mt-1 block w-full border-gray-300 bg-gray-100 rounded-md shadow-sm p-2 cursor-not-allowed" disabled>
                                </div>
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700">Teléfono</label>
                                    <input type="tel" id="phone" value="+54 9 2920 123456" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary p-2">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="bg-primary hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-lg transition shadow-md">
                                Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <i data-feather="dollar-sign" class="w-6 h-6 mr-2 text-primary"></i>
                        Historial de Pagos
                    </h2>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Pago</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Concepto</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Monto</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="payments-list" class="bg-white divide-y divide-gray-200">
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
        
    <script src="assets/js/index.js"></script>
    <script src="assets/js/perfil_pagos.js"></script>

</body>
</html>