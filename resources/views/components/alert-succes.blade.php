<!-- Toast Alert -->
<div id="successAlert"
    class="fixed top-5 right-5 z-[200] opacity-0 translate-y-2 pointer-events-none transition-all duration-300">

    <div class="bg-white rounded-3xl p-5 shadow-2xl border border-slate-100 w-80">

        <div class="flex items-start gap-4">

            <!-- Icon -->
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-check text-emerald-500"></i>
            </div>

            <!-- Content -->
            <div class="flex-1">
                <h3 class="font-black text-slate-900 text-sm">
                    Berhasil!
                </h3>

                <p id="alertMessage"
                    class="text-sm text-slate-500 mt-1 leading-relaxed">
                    {{ session('succes') }}
                </p>
            </div>

            <!-- Close -->
            <button onclick="hideAlert()"
                class="text-slate-400 hover:text-slate-700 transition">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>
    </div>
</div>

<script>
    let alertTimeout;

    function showSuccessAlert(message = 'Berhasil!') {

        const alert = document.getElementById('successAlert');
        const msgElement = document.getElementById('alertMessage');

        msgElement.innerText = message;

        // reset timeout lama
        clearTimeout(alertTimeout);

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
        alertTimeout = setTimeout(() => {
            hideAlert();
        }, 3000);
    }

    function hideAlert() {

        const alert = document.getElementById('successAlert');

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
    @if(session('success'))
        window.addEventListener('load', () => {
            showSuccessAlert("{{ session('success') }}");
        });
    @endif
</script>