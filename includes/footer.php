    <!-- Contact Section -->
    <section id="contacto" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-4xl font-bold text-center text-gray-800 mb-6">Contáctanos</h2>
                <p class="text-xl text-center text-gray-600 mb-12 max-w-3xl mx-auto">Estamos aquí para responder tus preguntas y ayudarte con tus reservas</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-6">Información de contacto</h3>
                        
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="bg-green-100 p-3 rounded-lg mr-4">
                                    <i data-feather="mail" class="w-6 h-6 text-green-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800 text-lg">Correo electrónico</h4>
                                    <p class="text-gray-600">contacto@patagonessports.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="bg-green-100 p-3 rounded-lg mr-4">
                                    <i data-feather="phone" class="w-6 h-6 text-green-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800 text-lg">Teléfono</h4>
                                    <p class="text-gray-600">+54 2920 123456</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="bg-green-100 p-3 rounded-lg mr-4">
                                    <i data-feather="map-pin" class="w-6 h-6 text-green-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800 text-lg">Ubicación</h4>
                                    <p class="text-gray-600">Av. Patagones 123, Carmen de Patagones, Buenos Aires, Argentina</p>
                                </div>
                            </div>
                            
                            <div class="mt-8">
                                <h4 class="font-medium text-gray-800 text-lg mb-4">Horario de atención</h4>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <div class="flex justify-between py-2 border-b border-gray-200">
                                        <span class="text-gray-600">Lunes a Viernes</span>
                                        <span class="font-medium text-gray-800">8:00 - 22:00</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-gray-200">
                                        <span class="text-gray-600">Sábados</span>
                                        <span class="font-medium text-gray-800">9:00 - 20:00</span>
                                    </div>
                                    <div class="flex justify-between py-2">
                                        <span class="text-gray-600">Domingos</span>
                                        <span class="font-medium text-gray-800">9:00 - 18:00</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-6">
                                <h4 class="font-medium text-gray-800 text-lg mb-4">Redes sociales</h4>
                                <div class="flex space-x-4">
                                    <a href="#" class="bg-gray-100 p-3 rounded-full text-gray-700 hover:bg-green-100 hover:text-green-600 transition">
                                        <i data-feather="facebook"></i>
                                    </a>
                                    <a href="#" class="bg-gray-100 p-3 rounded-full text-gray-700 hover:bg-pink-100 hover:text-pink-600 transition">
                                        <i data-feather="instagram"></i>
                                    </a>
                                    <a href="#" class="bg-gray-100 p-3 rounded-full text-gray-700 hover:bg-blue-100 hover:text-blue-600 transition">
                                        <i data-feather="twitter"></i>
                                    </a>
                                    <a href="#" class="bg-gray-100 p-3 rounded-full text-gray-700 hover:bg-red-100 hover:text-red-600 transition">
                                        <i data-feather="youtube"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-8 rounded-xl shadow-lg">
                        <form class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nombre completo*</label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    required
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-transparent transition">
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo electrónico*</label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    required
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-transparent transition">
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-transparent transition">
                            </div>
                            
                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Asunto*</label>
                                <select 
                                    id="subject" 
                                    required
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-transparent transition">
                                    <option value="">Seleccione un asunto</option>
                                    <option value="reservation">Reserva de canchas</option>
                                    <option value="event">Alquiler de salón</option>
                                    <option value="hostel">Albergue deportivo</option>
                                    <option value="membership">Membresía</option>
                                    <option value="other">Otro</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Mensaje*</label>
                                <textarea 
                                    id="message" 
                                    rows="4" 
                                    required
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-transparent transition">
                                </textarea>
                            </div>
                            
                            <button 
                                type="submit" 
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors w-full shadow-md hover:shadow-lg">
                                Enviar mensaje
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-16 bg-gray-800 text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h3 class="text-2xl font-bold mb-4">Suscríbete a nuestro boletín</h3>
                <p class="text-gray-300 mb-6">Recibe las últimas noticias, promociones e información sobre eventos directamente en tu correo.</p>
                <form class="flex flex-col sm:flex-row gap-4 max-w-xl mx-auto">
                    <input 
                        type="email" 
                        placeholder="Tu correo electrónico" 
                        required
                        class="flex-grow px-4 py-3 rounded-lg focus:outline-none text-gray-800">
                    <button 
                        type="submit" 
                        class="bg-green-600 hover:bg-green-700 px-6 py-3 rounded-lg font-medium transition-colors shadow-md hover:shadow-lg">
                        Suscribirse
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="http://static.photos/sport/200x200/1" alt="Escudo C. S. y D. P." class="w-10 h-10 object-contain rounded-full bg-white p-1">
                        <span class="text-xl font-bold">Patagones Sports</span>
                    </div>
                    <p class="text-gray-400 mb-4">Más que un club, una comunidad apasionada por el deporte y la vida social.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i data-feather="facebook"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i data-feather="instagram"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i data-feather="twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i data-feather="youtube"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4">Instalaciones</h3>
                    <ul class="space-y-2">
                        <li><a href="" class="text-gray-400 hover:text-white">Canchas de fútbol</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Salón de eventos</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Albergue deportivo</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Quinchos</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Vestuarios</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4">Enlaces útiles</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">Horarios</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Tarifas</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Reglamentos</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">FAQ</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Torneos</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4">Contacto</h3>
                    <ul class="space-y-2">
                        <li class="text-gray-400">Av. Patagones 123</li>
                        <li class="text-gray-400">Carmen de Patagones</li>
                        <li class="text-gray-400">Buenos Aires, Argentina</li>
                        <li class="text-gray-400">contacto@patagonessports.com</li>
                        <li class="text-gray-400">+54 2920 123456</li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-400">
                <p>© 2024 Club Social y Deportivo Patagones. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/index.js"></script>