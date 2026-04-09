<!-- Accessibility Widget -->
<div id="accessibility-widget">

    <!-- Toggle Button -->
    <button id="accessibility-toggle" title="Accessibility Tools">♿</button>

    <!-- Toolbar Panel -->
    <div id="accessibility-toolbar">

        <button class="toolbar-btn" id="increase-text" title="Increase Text Size">A+</button>
        <button class="toolbar-btn" id="decrease-text" title="Decrease Text Size">A-</button>
        <button class="toolbar-btn" id="toggle-contrast" title="Toggle High Contrast">🌓</button>
        <button class="toolbar-btn" id="read-page" title="Read Page">🔊</button>
        <button class="toolbar-btn" id="stop-reading" title="Stop Reading">⏹</button>

    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function(){

const toggleBtn = document.getElementById("accessibility-toggle");
const toolbar = document.getElementById("accessibility-toolbar");

const increaseBtn = document.getElementById('increase-text');
const decreaseBtn = document.getElementById('decrease-text');
const contrastBtn = document.getElementById('toggle-contrast');
const readBtn = document.getElementById('read-page');
const stopBtn = document.getElementById('stop-reading');

let currentFontSize = 16;

/* Toggle toolbar */
toggleBtn.addEventListener("click", () => {
    toolbar.classList.toggle("show-toolbar");
});

/* Increase text */
increaseBtn.addEventListener('click', () => {
    currentFontSize += 2;
    document.body.style.fontSize = currentFontSize + 'px';
});

/* Decrease text */
decreaseBtn.addEventListener('click', () => {
    if(currentFontSize > 10){
        currentFontSize -= 2;
        document.body.style.fontSize = currentFontSize + 'px';
    }
});

/* High contrast */
contrastBtn.addEventListener('click', () => {
    document.body.classList.toggle('high-contrast');
});

/* Read page */
readBtn.addEventListener('click', () => {
    const pageText = document.body.innerText;
    const speech = new SpeechSynthesisUtterance(pageText);

    speech.lang = "en-US";
    window.speechSynthesis.cancel();
    window.speechSynthesis.speak(speech);
});

/* Stop reading */
stopBtn.addEventListener('click', () => {
    window.speechSynthesis.cancel();
});

});
</script>