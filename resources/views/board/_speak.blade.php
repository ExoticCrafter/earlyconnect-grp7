{{-- Tap-to-speak with the browser's own text-to-speech. No package, and it works offline
     when the device has the voice installed. Usage: speakSymbol('I want water'). --}}
<script>
    window.boardVoice = @json($board['voice']);
    window.boardVolume = {{ (int) $board['volume'] }} / 100;

    function speakSymbol(text) {
        if (!('speechSynthesis' in window)) {
            alertBox('This browser cannot speak. Try Chrome or Edge.');
            return;
        }
        window.speechSynthesis.cancel();
        const u = new SpeechSynthesisUtterance(text);
        u.lang = window.boardVoice;
        u.volume = window.boardVolume;
        u.rate = 0.9;
        const match = window.speechSynthesis.getVoices().find(v => v.lang.replace('_', '-') === window.boardVoice);
        if (match) u.voice = match;
        window.speechSynthesis.speak(u);
    }

    function alertBox(message) {
        const box = document.getElementById('speak-warning');
        if (box) { box.textContent = message; box.classList.remove('d-none', 'hidden'); box.style.display = 'block'; }
    }
</script>
