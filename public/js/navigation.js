// Mobile Menu Toggle
document.addEventListener('DOMContentLoaded', function () {
    // Mobile Menu
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function () {
            mobileMenu.classList.toggle('hidden');

            const icon = mobileMenuButton.querySelector('i');
            if (mobileMenu.classList.contains('hidden')) {
                icon.classList.replace('fa-times', 'fa-bars');
            } else {
                icon.classList.replace('fa-bars', 'fa-times');
            }
        });
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function (e) {
       // Escape key untuk menutup modal
    if (e.key === 'Escape') {
        const searchModals = document.querySelectorAll('[x-data*="searchModal"]');
        searchModals.forEach(modal => {
            if (modal.__x && modal.__x.$data.isOpen) {
                modal.__x.$data.closeModal();
            }
        });
    }

    // Ctrl+K untuk membuka search
    if (e.ctrlKey && e.key === 'k') {
        e.preventDefault();
        const searchModals = document.querySelectorAll('[x-data*="searchModal"]');
        if (searchModals.length > 0) {
            searchModals[0].__x.$data.openModal();
        }
    }
    });
});

// Alpine.js Components - Updated with fixes
function searchModal() {
    return {
        isOpen: false,
        init() {
            // Pastikan modal selalu tertutup saat inisialisasi
            this.isOpen = false;
        },
        openModal() {
            this.isOpen = true;
            document.body.classList.add('overflow-hidden');
            this.$nextTick(() => {
                const input = this.$el.querySelector('[x-ref="mobileSearchInput"]');
                if (input) input.focus();
            });
        },
        closeModal() {
            this.isOpen = false;
            document.body.classList.remove('overflow-hidden');
            this.$dispatch('search-closed'); // Dispatch event untuk penanganan tambahan
        }
    }
}

function searchBox() {
    return {
        query: '',
        results: [],
        loading: false,
        showResults: false,

        async searchComics() {
            if (this.query.length < 2) {
                this.results = [];
                return;
            }

            this.loading = true;

            try {
                const response = await fetch(`/search?q=${encodeURIComponent(this.query)}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();

                if (data.status === 'success') {
                    this.results = data.data;
                } else {
                    this.results = [];
                    console.error('Search error:', data.message);
                }
            } catch (error) {
                console.error('Search error:', error);
                this.results = [];
            } finally {
                this.loading = false;
            }
        },

        handleSearch() {
            if (this.query.trim()) {
                window.location.href = `/search?q=${encodeURIComponent(this.query.trim())}`;
            }
        }
    }
}

// Fixed mobileSearch function
function mobileSearch() {
    return {
        query: '',
        results: [],
        loading: false,

        async searchComics() {
            if (this.query.length < 2) {
                this.results = [];
                return;
            }

            this.loading = true;

            try {
                const response = await fetch(`/search?q=${encodeURIComponent(this.query)}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();

                if (data.status === 'success') {
                    this.results = data.data;
                } else {
                    this.results = [];
                    console.error('Search error:', data.message);
                }
            } catch (error) {
                console.error('Search error:', error);
                this.results = [];
            } finally {
                this.loading = false;
            }
        },

        handleSearch() {
            if (this.query.trim()) {
                window.location.href = `/search?q=${encodeURIComponent(this.query.trim())}`;
                // Close modal after redirect
                this.closeModal();
            }
        },

        // Fixed closeModal method
        closeModal() {
            // Use Alpine's magic property to access parent data
            this.$dispatch('close-modal');
        }
    }
}