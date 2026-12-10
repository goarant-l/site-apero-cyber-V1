// Validation côté client pour le formulaire de connexion admin
function verifierSaisie() {
    const login    = document.getElementById("login");
    const mdp      = document.getElementById("mdp");
    const message  = document.getElementById("messageErreur");

    if (!login || !mdp || !message) return true; // pas sur la page connexion

    if (login.value.length < 3) {
        message.textContent = "Le login doit contenir au moins 3 caractères.";
        return false;
    } else if (mdp.value === "") {
        message.textContent = "Le mot de passe ne peut pas être vide.";
        return false;
    }

    message.textContent = "";
    return true;
}

// Attache la validation au formulaire de connexion admin s'il existe
document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("form[action='connexion_exe.php']");
    if (form) {
        form.addEventListener("submit", (e) => {
            if (!verifierSaisie()) e.preventDefault();
        });
    }
});


// Captcha pour le forumlaire de contact
const canvas = document.getElementById('captchaCanvas');

if (canvas) {
    const ctx = canvas.getContext('2d');
    const refreshBtn = document.getElementById('refreshBtn');
    const validateBtn = document.getElementById('validateBtn');
    const userInput = document.getElementById('userInput');
    const message = document.getElementById('message');
    const contactForm = canvas.closest('form');

    let currentCaptcha = '';
    let captchaValide = false;

    // Génère une chaîne de 6 caractères aléatoires pour le captcha
    function generateRandomText(length = 6) {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
        let result = '';
        for (let i = 0; i < length; i++) {
            result += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return result;
    }

    // Dessine le captcha avec lignes de bruit et rotation des caractères
    function drawCaptcha() {
        currentCaptcha = generateRandomText();

        // Fond
        ctx.fillStyle = '#f0f0f0';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // Lignes de bruit aléatoires
        for (let i = 0; i < 4; i++) {
            ctx.strokeStyle = `rgb(${Math.random() * 150}, ${Math.random() * 150}, ${Math.random() * 150})`;
            ctx.beginPath();
            ctx.moveTo(Math.random() * canvas.width, Math.random() * canvas.height);
            ctx.lineTo(Math.random() * canvas.width, Math.random() * canvas.height);
            ctx.lineWidth = 1.5;
            ctx.stroke();
        }

        // Rendu caractère par caractère avec rotation et décalage
        const startX = 20;
        const spacing = 28;
        ctx.textBaseline = 'middle';

        for (let i = 0; i < currentCaptcha.length; i++) {
            const char = currentCaptcha[i];
            const x = startX + i * spacing;
            const y = canvas.height / 2 + (Math.random() * 10 - 5);
            const angle = (Math.random() * 40 - 20) * (Math.PI / 180);

            ctx.save();
            ctx.translate(x, y);
            ctx.rotate(angle);
            ctx.font = `bold ${26 + Math.floor(Math.random() * 6)}px sans-serif`;
            ctx.fillStyle = `rgb(${Math.random() * 100}, ${Math.random() * 100}, ${Math.random() * 100})`;
            ctx.fillText(char, 0, 0);
            ctx.restore();
        }
    }

    // Vérifie si le captcha est valide, et permet d'envoyer le formulaire si c'est le cas
    function validateCaptcha() {
        const saisie = userInput.value.trim();

        if (saisie === '') {
            message.textContent = 'Veuillez saisir le code affiché.';
            message.style.color = 'red';
            captchaValide = false;
            return false;
        }

        if (saisie === currentCaptcha) {
            message.textContent = 'Captcha valide ! Envoi du formulaire...';
            message.style.color = 'green';
            captchaValide = true;
            return true;
        } else {
            message.textContent = 'Code incorrect, veuillez réessayer.';
            message.style.color = 'red';
            captchaValide = false;
            userInput.value = '';
            drawCaptcha();
            return false;
        }
    }

    // Événements
    refreshBtn.addEventListener('click', () => {
        userInput.value = '';
        message.textContent = '';
        drawCaptcha();
    });

    validateBtn.addEventListener('click', () => {
        if (validateCaptcha() && contactForm) {
            contactForm.submit();
        }
    });

    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            if (!captchaValide && !validateCaptcha()) {
                e.preventDefault();
            }
        });
    }

    // Initialisation au chargement de la page
    drawCaptcha();
}