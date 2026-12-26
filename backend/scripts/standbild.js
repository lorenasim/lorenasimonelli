/* Standbild auswählen: Video anhalten, die Sekunde landet im Feld «Standbild bei Sekunde» */
document.addEventListener('click', async (event) => {
    if (event.target.id !== 'standbild-button') return;

    const videoId = document.querySelector('input[name*="[_video]"]').value;
    const feld = document.querySelector('input[name*="[_standbild]"]');
    const video = document.querySelector('#standbild-video');

    if (!videoId) {
        alert('Bitte zuerst ein Video auswählen.');
        return;
    }

    const datei = await wp.media.attachment(videoId).fetch();
    video.src = datei.url + '#t=' + feld.value;
    video.style.display = 'block';

    // Carbon Fields merkt sich den Wert nur, wenn er wie eine Eingabe gesetzt wird
    const setValue = Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, 'value').set;
    video.onseeked = video.onpause = () => {
        setValue.call(feld, video.currentTime.toFixed(1));
        feld.dispatchEvent(new Event('input', { bubbles: true }));
    };
});
