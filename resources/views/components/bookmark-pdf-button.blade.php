@if ($bookmarks->count() > 0)
    <!-- Download PDF Button -->
    <button onclick="downloadBookmarkPDF()"
        class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-all duration-200 shadow-sm hover:shadow-md w-full sm:w-auto">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <span class="text-center flex-1">Download PDF</span>
    </button>
    </div>

    <script>
        async function downloadBookmarkPDF() {
            const btn = document.querySelector('button[onclick="downloadBookmarkPDF()"]');
            const originalContent = btn.innerHTML;
            
            // Show loading state
            btn.innerHTML = `
            <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Membuat PDF...
        `;
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');

            try {
                // Fetch the PDF
                const response = await fetch("{{ route('bookmark.pdf.download') }}");

                if (!response.ok) {
                    throw new Error('Gagal mengunduh PDF');
                }

                // Create blob from response
                const blob = await response.blob();
                const url = window.URL.createObjectURL(blob);

                // Create download link
                const a = document.createElement('a');
                a.href = url;
                a.download = `koleksi-komik-${new Date().toISOString().split('T')[0]}.pdf`;
                document.body.appendChild(a);
                a.click();

                // Cleanup
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);

                showToast('PDF berhasil diunduh!');
            } catch (error) {
                console.error('Download error:', error);
                showToast('Gagal mengunduh PDF: ' + error.message);
            } finally {
                // Reset button
                btn.innerHTML = originalContent;
                btn.disabled = false;
                btn.classList.remove('opacity-75', 'cursor-not-allowed');
            }
        }

        function showToast(message, isError = false) {
            const toast = document.createElement('div');
            toast.className = `fixed top-4 right-4 ${
            isError ? 'bg-red-600' : 'bg-gray-800'
        } text-white px-4 py-2 rounded-lg shadow-lg z-50 animate-fade-in`;
            toast.innerHTML = `
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2 ${
                    isError ? 'text-white' : 'text-green-400'
                }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${
                        isError ? 'M6 18L18 6M6 6l12 12' : 'M5 13l4 4L19 7'
                    }"></path>
                </svg>
                ${message}
            </div>
        `;
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.classList.add('animate-fade-out');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
    </script>
@endif
