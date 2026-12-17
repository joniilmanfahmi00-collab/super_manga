@props(['placement' => 'default'])

@if(app()->environment('production'))
    {{-- LOGIKA KANGGO LIVE SERVER --}}
    
    @if($placement === 'popup')
        <!-- IKLAN POP-UP (INTERSTITIAL) KANGGO NGAHALANGAN LAYAR 5 DETIK -->
        <div x-data="{ show: true, timer: 7 }" 
             x-init="let interval = setInterval(() => { 
                        timer--; 
                        if(timer === 0) clearInterval(interval); 
                     }, 1000);"
             x-show="show" 
             class="fixed inset-0 z-[100] flex items-center justify-center bg-black/80 backdrop-blur-sm"
             x-transition.opacity>
            
            <div class="relative bg-white p-2 rounded-xl shadow-2xl max-w-sm w-full mx-4 flex flex-col items-center">
                <!-- Tombol Close (Muncul saatos timer béak) -->
                <button x-show="timer === 0" 
                        @click="show = false" 
                        class="absolute -top-3 -right-3 bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold shadow-md hover:bg-red-700">
                    X
                </button>
                
                <!-- Teks Waktu Nunggu -->
                <div x-show="timer > 0" class="absolute -top-3 -right-3 bg-gray-800 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold shadow-md text-sm">
                    <span x-text="timer"></span>
                </div>

                <div class="w-full text-center text-xs text-gray-400 mb-1">Advertisement</div>
                
                <!-- Simpen Script Adsterra ukuran KOTAK (Misal: 300x250) di dieu -->
                <div class="w-[300px] h-[250px] bg-gray-100 flex items-center justify-center">
                    <script>
                            atOptions = {
                            'key' : 'a1acc43cdd544cb8ea9b42e0e2acc1a7',
                            'format' : 'iframe',
                            'height' : 250,
                            'width' : 300,
                            'params' : {}
                        };
                    </script>
                    <script src="https://www.highrevenueformat.com/a1acc43cdd544cb8ea9b42e0e2acc1a7/invoke.js"></script>
                </div>
            </div>
        </div>
        
    @elseif($placement === 'floating')
        <!-- IKLAN FLOATING BOTTOM RESPONSIVE -->
        <div class="fixed bottom-0 left-0 w-full z-50 flex justify-center pointer-events-none mb-2">
            <div class="pointer-events-auto bg-white/90 backdrop-blur-md p-1 shadow-lg rounded-t-lg">
                <!-- Banner Mobile (320x50) - Tampil di layar letik, leungit di layar gede -->
                <div class="block md:hidden w-[320px] h-[50px]">
                    <script>
                        atOptions = {
                            'key' : 'd90ea9eb6cbcccd643996e270191b086',
                            'format' : 'iframe',
                            'height' : 50,
                            'width' : 320,
                            'params' : {}
                        };
                    </script>
                    <script src="https://www.highrevenueformat.com/d90ea9eb6cbcccd643996e270191b086/invoke.js"></script>
                </div>
                
                <!-- Banner Desktop (728x90) - Leungit di layar letik, tampil di layar gede -->
                <div class="hidden md:block w-[728px] h-[90px]">
                    <script>
                        atOptions = {
                            'key' : '6ca67d1810e428cf961626a2087f02e8',
                            'format' : 'iframe',
                            'height' : 90,
                            'width' : 728,
                            'params' : {}
                        };
                    </script>
                    <script src="https://www.highrevenueformat.com/6ca67d1810e428cf961626a2087f02e8/invoke.js"></script>
                </div>
            </div>
        </div>

    @elseif(in_array($placement, ['read-top', 'read-middle', 'read-bottom']))
        <!-- IKLAN DI JERO HALAMAN BACA (RESPONSIVE BANNER) -->
        <div class="flex items-center justify-center my-6 w-full">
             <!-- Banner Mobile (Tampil mung di layar letik/hape) -->
            <div class="block md:hidden bg-gray-50 rounded min-h-[50px] w-full max-w-[320px] overflow-hidden flex items-center justify-center">
                  <!-- Simpen Script Adsterra ukuran Mobile (320x50 atawa 300x250) di dieu -->
                    <script>
                        atOptions = {
                        'key' : 'd90ea9eb6cbcccd643996e270191b086',
                        'format' : 'iframe',
                        'height' : 50,
                        'width' : 320,
                        'params' : {}
                        };
                    </script>
                    <script src="https://www.highrevenueformat.com/d90ea9eb6cbcccd643996e270191b086/invoke.js"></script>
             </div>

             <!-- Banner Desktop (Tampil mung di layar laptop/tablet) -->
             <div class="hidden md:flex bg-gray-50 rounded min-h-[90px] w-full max-w-[728px] overflow-hidden items-center justify-center">
                  <!-- Simpen Script Adsterra ukuran Desktop (728x90) di dieu -->
                    <script>
                        atOptions = {
                            'key' : '6ca67d1810e428cf961626a2087f02e8',
                            'format' : 'iframe',
                            'height' : 90,
                            'width' : 728,
                            'params' : {}
                        };
                    </script>
                    <script src="https://www.highrevenueformat.com/6ca67d1810e428cf961626a2087f02e8/invoke.js"></script>
             </div>
        </div>
        
    @else
        <!-- IKLAN IN-ARTICLE (NATIVE / BANNER RESPONSIVE) -->
        <div class="flex items-center justify-center my-4">
             <!-- Banner Mobile (Misal: 300x250 atawa 320x50) -->
             <div class="block md:hidden bg-gray-50 rounded min-h-[50px] w-full max-w-[320px] overflow-hidden">
                    <script>
                        atOptions = {
                        'key' : 'd90ea9eb6cbcccd643996e270191b086',
                        'format' : 'iframe',
                        'height' : 50,
                        'width' : 320,
                        'params' : {}
                        };
                    </script>
                    <script src="https://www.highrevenueformat.com/d90ea9eb6cbcccd643996e270191b086/invoke.js"></script>
             </div>

             <!-- Banner Desktop (Misal: 728x90) -->
             <div class="hidden md:block bg-gray-50 rounded min-h-[90px] w-full max-w-[728px] overflow-hidden">
                    <script>
                        atOptions = {
                            'key' : '6ca67d1810e428cf961626a2087f02e8',
                            'format' : 'iframe',
                            'height' : 90,
                            'width' : 728,
                            'params' : {}
                        };
                    </script>
                    <script src="https://www.highrevenueformat.com/6ca67d1810e428cf961626a2087f02e8/invoke.js"></script>
             </div>
        </div>
    @endif

@else
    {{-- LOGIKA KANGGO LOKAL / TAHAP DEVELOPMENT --}}
    
    @if($placement === 'popup')
        <div x-data="{ show: true, timer: 5 }" 
             x-init="let interval = setInterval(() => { timer--; if(timer === 0) clearInterval(interval); }, 1000);"
             x-show="show" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm">
            <div class="relative bg-ba-cream p-4 rounded-xl shadow-2xl max-w-sm w-full mx-4 border border-ba-cyan text-center">
                <button x-show="timer === 0" @click="show = false" class="absolute -top-3 -right-3 bg-red-500 text-white rounded-full w-8 h-8 font-bold">X</button>
                <div x-show="timer > 0" class="absolute -top-3 -right-3 bg-gray-600 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold"><span x-text="timer"></span></div>
                <div class="h-[250px] flex items-center justify-center border-2 border-dashed border-gray-400 rounded-lg">
                    <span class="font-secondary tracking-widest font-bold text-ba-muted">
                        <script>
                            atOptions = {
                                'key' : 'a1acc43cdd544cb8ea9b42e0e2acc1a7',
                                'format' : 'iframe',
                                'height' : 250,
                                'width' : 300,
                                'params' : {}
                            };
                        </script>
                        <script src="https://www.highrevenueformat.com/a1acc43cdd544cb8ea9b42e0e2acc1a7/invoke.js"></script>
                    </span>
                </div>
            </div>
        </div>
        
    @elseif($placement === 'floating')
        <div class="fixed bottom-0 left-0 w-full z-50 flex justify-center pointer-events-none mb-0">
            <div class="pointer-events-auto bg-ba-cream/90 border-t-2 border-x-2 border-ba-cyan/50 p-2 rounded-t-xl shadow-lg text-center">
                <!-- Dummy Mobile -->
                <div class="block md:hidden w-[320px] h-[50px] border border-dashed border-gray-400 flex items-center justify-center text-xs">
                    <script>
                        atOptions = {
                            'key' : 'd90ea9eb6cbcccd643996e270191b086',
                            'format' : 'iframe',
                            'height' : 50,
                            'width' : 320,
                            'params' : {}
                        };
                        </script>
                    <script src="https://www.highrevenueformat.com/d90ea9eb6cbcccd643996e270191b086/invoke.js"></script>
                </div>
                <!-- Dummy Desktop -->
                <div class="hidden md:block w-[728px] h-[90px] border border-dashed border-gray-400 flex items-center justify-center">
                    <script>
                        atOptions = {
                            'key' : '6ca67d1810e428cf961626a2087f02e8',
                            'format' : 'iframe',
                            'height' : 90,
                            'width' : 728,
                            'params' : {}
                        };
                    </script>
                    <script src="https://www.highrevenueformat.com/6ca67d1810e428cf961626a2087f02e8/invoke.js"></script>
                </div>
            </div>
        </div>

    @elseif(in_array($placement, ['read-top', 'read-middle', 'read-bottom']))
        <!-- IKLAN DI JERO HALAMAN BACA (RESPONSIVE BANNER) -->
        <div class="flex items-center justify-center my-6 w-full">
             <!-- Banner Mobile (Tampil mung di layar letik/hape) -->
             <div class="block md:hidden bg-gray-50 rounded min-h-[50px] w-full max-w-[320px] overflow-hidden flex items-center justify-center">
                  <!-- Simpen Script Adsterra ukuran Mobile (320x50 atawa 300x250) di dieu -->
                    <script>
                        atOptions = {
                        'key' : 'd90ea9eb6cbcccd643996e270191b086',
                        'format' : 'iframe',
                        'height' : 50,
                        'width' : 320,
                        'params' : {}
                        };
                    </script>
                    <script src="https://www.highrevenueformat.com/d90ea9eb6cbcccd643996e270191b086/invoke.js"></script>
             </div>

             <!-- Banner Desktop (Tampil mung di layar laptop/tablet) -->
             <div class="hidden md:flex bg-gray-50 rounded min-h-[90px] w-full max-w-[728px] overflow-hidden items-center justify-center">
                  <!-- Simpen Script Adsterra ukuran Desktop (728x90) di dieu -->
                    <script>
                        atOptions = {
                            'key' : '6ca67d1810e428cf961626a2087f02e8',
                            'format' : 'iframe',
                            'height' : 90,
                            'width' : 728,
                            'params' : {}
                        };
                    </script>
                    <script src="https://www.highrevenueformat.com/6ca67d1810e428cf961626a2087f02e8/invoke.js"></script>
             </div>
        </div>
        
    @else
        <div class="flex flex-col items-center justify-center my-6 space-y-2 w-full">
            <div class="block md:hidden bg-ba-cream/50 border border-dashed border-ba-cyan/50 w-full max-w-[320px] h-[50px] flex items-center justify-center rounded">
                <span class="text-xs font-secondary text-ba-muted">
                    <script>
                    atOptions = {
                        'key' : 'd90ea9eb6cbcccd643996e270191b086',
                        'format' : 'iframe',
                        'height' : 50,
                        'width' : 320,
                        'params' : {}
                    };
                  </script>
                  <script src="https://www.highrevenueformat.com/d90ea9eb6cbcccd643996e270191b086/invoke.js"></script>
                </span>
            </div>
            <div class="hidden md:flex bg-ba-cream/50 border border-dashed border-ba-cyan/50 w-full max-w-[728px] h-[90px] items-center justify-center rounded">
                <span class="font-secondary tracking-widest text-ba-muted">
                    <script>
                    atOptions = {
                        'key' : '6ca67d1810e428cf961626a2087f02e8',
                        'format' : 'iframe',
                        'height' : 90,
                        'width' : 728,
                        'params' : {}
                    };
                  </script>
                  <script src="https://www.highrevenueformat.com/6ca67d1810e428cf961626a2087f02e8/invoke.js"></script>
                </span>
            </div>
        </div>
    @endif
@endif