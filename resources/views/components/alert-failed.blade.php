<!-- Error Toast Alert -->
<div id="errorAlert"
    class="fixed top-5 right-5 z-[200] opacity-0 translate-y-2 pointer-events-none transition-all duration-300">

    <div class="bg-white rounded-3xl p-5 shadow-2xl border border-red-100 w-80">

        <div class="flex items-start gap-4">

            <!-- Icon -->
            <div class="w-12 h-12 rounded-2xl bg-red-100 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-circle-xmark text-red-500"></i>
            </div>

            <!-- Content -->
            <div class="flex-1">

                <h3 class="font-black text-slate-900 text-sm">
                    Gagal!
                </h3>

                <p id="errorMessage"
                    class="text-sm text-slate-500 mt-1 leading-relaxed">
                    {{ session('errors') }}
                </p>

            </div>

            <!-- Close -->
            <button onclick="hideErrorAlert()"
                class="text-slate-400 hover:text-slate-700 transition">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>
    </div>
</div>

<script>
    let errorAlertTimeout;

    function showErrorAlert(message = 'Terjadi kesalahan!') {

        const alert = document.getElementById('errorAlert');
        const msgElement = document.getElementById('errorMessage');

        msgElement.innerText = message;

        // reset timeout lama
        clearTimeout(errorAlertTimeout);

        // tampilkan
        alert.classList.remove(
            'opacity-0',
            'translate-y-2',
            'pointer-events-none'
        );

        alert.classList.add(
            'opacity-100',
            'translate-y-0'
        );

        // auto hide
        errorAlertTimeout = setTimeout(() => {
            hideErrorAlert();
        }, 3000);
    }

    function hideErrorAlert() {

        const alert = document.getElementById('errorAlert');

        alert.classList.remove(
            'opacity-100',
            'translate-y-0'
        );

        alert.classList.add(
            'opacity-0',
            'translate-y-2',
            'pointer-events-none'
        );
    }

    // Laravel Session Trigger
    @if(session('error'))
        window.addEventListener('load', () => {
            showErrorAlert("{{ session('error') }}");
        });
    @endif
</script>