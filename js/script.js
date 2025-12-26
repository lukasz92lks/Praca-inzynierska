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

let selectedLeft = null;
let selectedRight = null;
let matched = 0;

const items = document.querySelectorAll('.match-item');
const result = document.getElementById('result');

items.forEach(item => {
    item.addEventListener('click', () => {

        if (item.classList.contains('matched')) return;

        if (item.dataset.side === 'left') {
            if (selectedLeft) selectedLeft.classList.remove('active');
            selectedLeft = item;
            item.classList.add('active');
        }

        if (item.dataset.side === 'right') {
            if (selectedRight) selectedRight.classList.remove('active');
            selectedRight = item;
            item.classList.add('active');
        }

        if (selectedLeft && selectedRight) {
            checkMatch();
        }
    });
});

function checkMatch() {
    if (selectedLeft.dataset.id === selectedRight.dataset.id) {
        selectedLeft.classList.add('matched');
        selectedRight.classList.add('matched');
        matched++;

        result.textContent = 'Dobrze! ✅';
        result.className = 'match-result success';
    } else {
        result.textContent = 'Źle ❌';
        result.className = 'match-result error';

        setTimeout(() => {
            selectedLeft.classList.remove('active');
            selectedRight.classList.remove('active');
        }, 500);
    }

    selectedLeft = null;
    selectedRight = null;
}

