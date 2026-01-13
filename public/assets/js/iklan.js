var counter = 1;
setInterval(function(){
    document.getElementById('radio' + counter).checked = true;
    counter++;
    if(counter > 3){
        counter = 1;
    }
}, 3000);

window.addEventListener('load', function() {
  const audio = document.getElementById('bgMusic');

  const tryPlay = () => {
    audio.muted = false;
    audio.volume = 1.0;

    audio.play().then(() => {
      console.log("Audio berhasil diputar");
    }).catch(error => {
      console.log("Gagal memutar:", error);

      document.getElementById('playButton').style.display = 'block';
    });
  };

  tryPlay();

  document.addEventListener('click', function() {
    tryPlay();
  }, { once: true });
});

const countdownDuration = 14 * 3600 + 38 * 60 + 5;
let remainingTime = countdownDuration;

function updateTimer() {
    const hours = Math.floor(remainingTime / 3600);
    const minutes = Math.floor((remainingTime % 3600) / 60);
    const seconds = remainingTime % 60;

        document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
        document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
        document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');

        if (remainingTime <= 0) {
            clearInterval(timerInterval);
            document.querySelector('.flash-sale-title').textContent = 'SALE ENDED';
        } else {
             remainingTime--;
        }
    }
const timerInterval = setInterval(updateTimer, 1000);
updateTimer();
