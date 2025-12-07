<div class="max-w-7xl mx-auto pb-4 px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-3 sm:p-4 lg:p-6">
        <div class="flex flex-col sm:flex-row items-center sm:items-center justify-between space-y-4 sm:space-y-0">
            <!-- Left Content - Icon & Info -->
            <div class="flex items-center space-x-3 w-full sm:w-auto">
                <div class="flex-shrink-0">
                    <div
                        class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6 text-white" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-lg sm:text-xl font-semibold text-gray-900 truncate">Laporan Rekomendasi</h3>
                    <p class="text-sm sm:text-base text-gray-600 line-clamp-2">Unduh analisis lengkap rekomendasi komik
                        dengan model KNN</p>
                </div>
            </div>

            <!-- Right Content - Buttons -->
            <div
                class="flex flex-col xs:flex-row items-stretch xs:items-center space-y-2 xs:space-y-0 xs:space-x-3 w-full sm:w-auto">
                <!-- Preview Button -->
                <button onclick="previewPDF('{{ $komik->slug }}')"
                    class="inline-flex items-center justify-center px-3 sm:px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200 cursor-pointer w-full xs:w-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 flex-shrink-0" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span class="truncate">Preview</span>
                </button>

                <!-- Download PDF Button -->
                <button onclick="downloadPDF('{{ $komik->slug }}')" id="download-pdf-btn"
                    class="inline-flex items-center justify-center px-4 sm:px-6 py-2 bg-gradient-to-r from-blue-500 to-purple-600 border border-transparent rounded-lg text-sm font-medium text-white hover:from-blue-600 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl cursor-pointer w-full xs:w-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 flex-shrink-0" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="button-text truncate">Unduh PDF</span>
                </button>
            </div>
        </div>

        <!-- Progress Bar (Hidden by default) -->
        <div id="pdf-progress" class="hidden mt-4">
            <div class="bg-gray-200 rounded-full h-2">
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-2 rounded-full transition-all duration-300"
                    style="width: 0%" id="progress-bar"></div>
            </div>
            <p class="text-sm text-gray-600 mt-2 text-center" id="progress-text">Memproses data...</p>
        </div>
    </div>
</div>

<script>
    // PDF Download Function
    async function downloadPDF(slug) {
        const btn = document.getElementById('download-pdf-btn');
        const progressContainer = document.getElementById('pdf-progress');
        const progressBar = document.getElementById('progress-bar');
        const progressText = document.getElementById('progress-text');
        const buttonText = btn.querySelector('.button-text');

        // Show loading state
        btn.disabled = true;
        btn.classList.add('opacity-75', 'cursor-not-allowed');
        buttonText.textContent = 'Memproses...';
        progressContainer.classList.remove('hidden');

        // Simulate progress
        let progress = 0;
        const progressInterval = setInterval(() => {
            progress += Math.random() * 30;
            if (progress > 90) progress = 90;
            progressBar.style.width = progress + '%';

            if (progress < 30) {
                progressText.textContent = 'Menganalisis data komik...';
            } else if (progress < 60) {
                progressText.textContent = 'Menghitung rekomendasi KNN...';
            } else if (progress < 90) {
                progressText.textContent = 'Menyiapkan laporan PDF...';
            }
        }, 200);

        try {
            // Create download link
            const downloadUrl = `/komik/${slug}/pdf/download`;

            // Create hidden link and trigger download
            const link = document.createElement('a');
            link.href = downloadUrl;
            link.download = `komik-${slug}-rekomendasi-${new Date().toISOString().split('T')[0]}.pdf`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            // Complete progress
            setTimeout(() => {
                clearInterval(progressInterval);
                progressBar.style.width = '100%';
                progressText.textContent = 'PDF berhasil diunduh!';

                // Reset after 2 seconds
                setTimeout(() => {
                    btn.disabled = false;
                    btn.classList.remove('opacity-75', 'cursor-not-allowed');
                    buttonText.textContent = 'Unduh PDF';
                    progressContainer.classList.add('hidden');
                    progressBar.style.width = '0%';
                }, 2000);
            }, 1000);

        } catch (error) {
            clearInterval(progressInterval);
            console.error('Error downloading PDF:', error);

            // Show error state
            progressText.textContent = 'Gagal mengunduh PDF. Silakan coba lagi.';
            progressBar.style.width = '100%';
            progressBar.classList.add('bg-red-500');

            // Reset after 3 seconds
            setTimeout(() => {
                btn.disabled = false;
                btn.classList.remove('opacity-75', 'cursor-not-allowed');
                buttonText.textContent = 'Unduh PDF';
                progressContainer.classList.add('hidden');
                progressBar.style.width = '0%';
                progressBar.classList.remove('bg-red-500');
            }, 3000);
        }
    }

    // PDF Preview Function
    function previewPDF(slug) {
        const previewUrl = `/komik/${slug}/pdf/preview`;
        window.open(previewUrl, '_blank', 'width=1000,height=800,scrollbars=yes,resizable=yes');
    }
</script>
