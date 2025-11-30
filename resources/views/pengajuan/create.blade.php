@extends('layouts.app')
@section('title', 'Buat Pengajuan Baru')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="text-center mb-10">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-700 rounded-2xl shadow-lg mb-4">
            <i class="fas fa-file-medical text-white text-2xl"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-800 mb-3">Ajukan Belanja Operasional Baru</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Isi formulir di bawah ini untuk mengajukan belanja operasional baru
        </p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
        <!-- Form Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-8">
            <div class="flex items-center gap-4">
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-clipboard-list text-xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold">Formulir Pengajuan</h2>
                    <p class="text-blue-100 opacity-90 mt-1">Isi data dengan lengkap dan benar</p>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Jenis Belanja -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-tag text-blue-500"></i>
                        Jenis Belanja
                    </label>
                    <input type="text" name="jenis_belanja" required 
                           class="w-full px-4 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 shadow-sm"
                           placeholder="Contoh: ATK, Consumable, Jasa, dll.">
                    @error('jenis_belanja') 
                        <div class="flex items-center gap-2 mt-2 text-red-600 text-sm">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Bidang Pengaju -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-building text-blue-500"></i>
                        Bidang Pengaju
                    </label>
                    <div class="relative">
                        <input type="text" value="{{ auth()->user()->bidang?->nama_bidang ?? 'Tidak ada bidang' }}" 
                               class="w-full px-4 py-4 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 cursor-not-allowed shadow-sm" readonly>
                        <div class="absolute right-3 top-1/2 transform -translate-y-1/2">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                    </div>
                </div>

                <!-- Estimasi Biaya -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-money-bill-wave text-green-500"></i>
                        Estimasi Biaya (Rp)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500">Rp</span>
                        </div>
                        <input type="number" name="estimasi_biaya" min="1" required 
                               class="w-full pl-12 pr-4 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 shadow-sm"
                               placeholder="0">
                    </div>
                    @error('estimasi_biaya') 
                        <div class="flex items-center gap-2 mt-2 text-red-600 text-sm">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Jumlah -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-boxes text-orange-500"></i>
                        Jumlah
                    </label>
                    <input type="number" name="jumlah" min="1" required 
                           class="w-full px-4 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 shadow-sm"
                           placeholder="0">
                    @error('jumlah') 
                        <div class="flex items-center gap-2 mt-2 text-red-600 text-sm">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Rincian Barang/Jasa -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-list-ul text-purple-500"></i>
                        Rincian Barang/Jasa
                    </label>
                    <textarea name="rincian_barang" rows="4" required 
                              class="w-full px-4 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 shadow-sm resize-none"
                              placeholder="Tulis rincian lengkap barang/jasa yang diajukan..."></textarea>
                    @error('rincian_barang') 
                        <div class="flex items-center gap-2 mt-2 text-red-600 text-sm">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Lampiran -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-paperclip text-indigo-500"></i>
                        Lampiran (PDF/Gambar max 5MB)
                    </label>
                    <div class="relative border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center hover:border-blue-400 transition-colors duration-300 bg-gray-50" id="fileUploadArea">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-400"></i>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Klik untuk upload atau drag & drop</p>
                                <p class="text-xs text-gray-500">PDF, JPG, JPEG, PNG (Maks. 5MB)</p>
                            </div>
                        </div>
                        <input type="file" name="lampiran" accept=".pdf,.jpg,.jpeg,.png" id="fileInput"
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    </div>
                    <div class="mt-2 text-xs text-gray-500 flex items-center gap-2">
                        <i class="fas fa-info-circle text-blue-500"></i>
                        File lampiran opsional, namun disarankan untuk kelengkapan data
                    </div>
                </div>

                <!-- Keterangan Tambahan -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-sticky-note text-yellow-500"></i>
                        Keterangan Tambahan (Opsional)
                    </label>
                    <textarea name="keterangan" rows="3"
                              class="w-full px-4 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 shadow-sm resize-none"
                              placeholder="Tambahkan keterangan atau catatan khusus jika diperlukan..."></textarea>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-12 pt-8 border-t border-gray-200 flex flex-col sm:flex-row justify-end gap-4">
                <a href="{{ route('dashboard') }}" 
                   class="group inline-flex items-center justify-center gap-2 px-8 py-4 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                    Kembali
                </a>
                <button type="submit" 
                        class="group inline-flex items-center justify-center gap-3 bg-gradient-to-r from-blue-600 to-blue-800 text-white font-semibold px-10 py-4 rounded-xl hover:from-blue-700 hover:to-blue-900 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                    <i class="fas fa-paper-plane group-hover:translate-x-1 transition-transform"></i>
                    Ajukan Sekarang
                </button>
            </div>
        </form>
    </div>

    <!-- Tips Section -->
    <div class="mt-8 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6 border border-blue-100">
        <div class="flex items-start gap-4">
            <div class="bg-blue-100 p-3 rounded-xl">
                <i class="fas fa-lightbulb text-blue-600 text-xl"></i>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800 mb-2">Tips Pengisian Formulir</h3>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Isi jenis belanja dengan spesifik dan jelas</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Berikan rincian barang/jasa yang detail</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Lampirkan dokumen pendukung jika diperlukan</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    input:focus, textarea:focus {
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    #fileUploadArea:hover {
        border-color: #3b82f6;
        background-color: #f8fafc;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // File upload preview
        const fileInput = document.getElementById('fileInput');
        const fileUploadArea = document.getElementById('fileUploadArea');
        
        fileInput.addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                const fileName = e.target.files[0].name;
                const fileSize = (e.target.files[0].size / 1024 / 1024).toFixed(2);
                fileUploadArea.innerHTML = `
                    <div class="flex flex-col items-center justify-center gap-2">
                        <i class="fas fa-file text-2xl text-green-500"></i>
                        <p class="text-sm font-medium text-gray-700">${fileName}</p>
                        <p class="text-xs text-gray-500">File berhasil dipilih (${fileSize} MB)</p>
                    </div>
                    <input type="file" name="lampiran" accept=".pdf,.jpg,.jpeg,.png" id="fileInput"
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                `;
                fileUploadArea.classList.remove('border-gray-300');
                fileUploadArea.classList.add('border-green-400', 'bg-green-50');
                
                // Re-attach event listener to new input
                const newFileInput = document.getElementById('fileInput');
                newFileInput.addEventListener('change', arguments.callee);
            }
        });
        
        // Drag and drop functionality
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight() {
            fileUploadArea.classList.add('border-blue-400', 'bg-blue-50');
        }
        
        function unhighlight() {
            fileUploadArea.classList.remove('border-blue-400', 'bg-blue-50');
        }
        
        fileUploadArea.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files;
            
            if (files.length > 0) {
                const fileName = files[0].name;
                const fileSize = (files[0].size / 1024 / 1024).toFixed(2);
                fileUploadArea.innerHTML = `
                    <div class="flex flex-col items-center justify-center gap-2">
                        <i class="fas fa-file text-2xl text-green-500"></i>
                        <p class="text-sm font-medium text-gray-700">${fileName}</p>
                        <p class="text-xs text-gray-500">File berhasil diupload (${fileSize} MB)</p>
                    </div>
                    <input type="file" name="lampiran" accept=".pdf,.jpg,.jpeg,.png" id="fileInput"
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                `;
                fileUploadArea.classList.remove('border-gray-300');
                fileUploadArea.classList.add('border-green-400', 'bg-green-50');
                
                // Re-attach event listener to new input
                const newFileInput = document.getElementById('fileInput');
                newFileInput.addEventListener('change', function(e) {
                    if (e.target.files.length > 0) {
                        const fileName = e.target.files[0].name;
                        const fileSize = (e.target.files[0].size / 1024 / 1024).toFixed(2);
                        fileUploadArea.innerHTML = `
                            <div class="flex flex-col items-center justify-center gap-2">
                                <i class="fas fa-file text-2xl text-green-500"></i>
                                <p class="text-sm font-medium text-gray-700">${fileName}</p>
                                <p class="text-xs text-gray-500">File berhasil dipilih (${fileSize} MB)</p>
                            </div>
                            <input type="file" name="lampiran" accept=".pdf,.jpg,.jpeg,.png" id="fileInput"
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        `;
                    }
                });
            }
        }
    });
</script>
@endsection