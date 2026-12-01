document.querySelectorAll('.flashcard').forEach(card => {
    card.addEventListener('click', () => {
        card.classList.toggle('flipped');
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const alert = document.getElementById('close-alert');
    if (!alert) return;

    setTimeout(() => {
        alert.classList.add('hide');
    }, 3000);

    setTimeout(() => {
        alert.remove();
    }, 3500);
});

document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".match-card");

    let errors = 0;
    const errorCounter = document.getElementById("errorCount");
    let leftSelected = null;
    let rightSelected = null;
    let lock = false;

    cards.forEach(card => {
        card.addEventListener("click", () => {
            if (lock) return;
            if (card.classList.contains("matched")) return;

            const side = card.dataset.side;

            // Lewa kolumna
            if (side === "left") {
                if (leftSelected) {
                    leftSelected.classList.remove("selected");
                }
                leftSelected = card;
                card.classList.add("selected");
            }

            // Prawa kolumna
            if (side === "right") {
                if (rightSelected) {
                    rightSelected.classList.remove("selected");
                }
                rightSelected = card;
                card.classList.add("selected");
            }

            if (leftSelected && rightSelected) {
                checkMatch();
            }
        });
    });

    function checkMatch() {
        lock = true;

        if (leftSelected.dataset.id === rightSelected.dataset.id) {
        //dobra para
            leftSelected.classList.add("matched");
            rightSelected.classList.add("matched");
        } else {
        //zła para
            errors++;
            errorCounter.textContent = errors;

            setTimeout(() => {
            leftSelected.classList.remove("selected");
            rightSelected.classList.remove("selected");
            }, 600);
        }


        setTimeout(() => {
            leftSelected.classList.remove("selected");
            rightSelected.classList.remove("selected");
            leftSelected = null;
            rightSelected = null;
            lock = false;
            checkFinish();
        }, 700);
    }

    function checkFinish() {
        const remaining = document.querySelectorAll(".match-card:not(.matched)");
        if (remaining.length === 0) {
            setTimeout(() => {
                alert("🎉 Brawo! Dopasowałeś wszystkie pary!");
            }, 300);
        }
    }
});

const imageInput = document.getElementById('image');

if (imageInput) {
    imageInput.addEventListener('change', function() {
        const fileName = this.files.length ? this.files[0].name : 'Nie wybrano pliku';
        document.getElementById('fileName').textContent = fileName;
    });
}



