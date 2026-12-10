<div class="contact-section">
  <h1><i class="bi bi-envelope-open"></i> Contactez-nous</h1>
  <p style="margin-top:1.2rem;color:#6c757d;max-width:500px;margin-left:auto;margin-right:auto;">
    Une question sur nos produits, un partenariat à proposer, ou simplement l'envie de partager un bon moment ?
    Écrivez-nous !
  </p>

  <div style="max-width:480px;margin:2rem auto;background:#fff;border-radius:10px;padding:2rem;box-shadow:0 4px 18px rgba(26,43,68,.15);">
    <form id="contactForm" method="post">
      <div class="form-group">
        <label for="nom_contact">Votre nom</label>
        <input type="text" id="nom_contact" name="nom" placeholder="Jean Dupont" required>
      </div>
      <div class="form-group">
        <label for="email_contact">Votre e-mail</label>
        <input type="email" id="email_contact" name="email" placeholder="jean@exemple.fr" required>
      </div>
      <div class="form-group">
        <label for="message_contact">Message</label>
        <textarea id="message_contact" name="message" rows="5"
          style="width:100%;padding:.6rem .9rem;border:1.5px solid #ccc;border-radius:4px;font-family:'Lato',sans-serif;font-size:.95rem;resize:vertical;"
          placeholder="Votre message…" required></textarea>
      </div>

      <!-- Vérification anti-spam Captcha (Mission 10) -->
      <div class="form-group captcha-container" style="margin-top:1rem;padding:1rem;background:#f8f9fa;border:1px solid #dee2e6;border-radius:6px;">
        <label for="userInput" style="display:block;margin-bottom:.5rem;">Vérification anti-robot</label>
        <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.6rem;">
          <canvas id="captchaCanvas" width="200" height="70" style="border:1px solid #ccc;border-radius:4px;"></canvas>
          <button id="refreshBtn" type="button" title="Rafraîchir le code"
            style="padding:.5rem .75rem;border:1px solid #ccc;border-radius:4px;background:#fff;cursor:pointer;">
            <i class="bi bi-arrow-clockwise"></i>
          </button>
        </div>
        <div style="display:flex;gap:.5rem;">
          <input type="text" id="userInput" placeholder="Entrez le texte" autocomplete="off"
            style="flex:1;padding:.5rem .8rem;border:1.5px solid #ccc;border-radius:4px;" />
          <button id="validateBtn" type="button"
            style="padding:.5rem 1rem;border:none;border-radius:4px;background:#1a2b44;color:#fff;cursor:pointer;">
            Valider
          </button>
        </div>
        <p id="message" style="margin-top:.5rem;margin-bottom:0;font-size:.85rem;font-weight:bold;"></p>
      </div>

      <button type="submit" class="btn-apero" style="width:100%;margin-top:.5rem;">
        <i class="bi bi-send"></i> Envoyer
      </button>
    </form>
  </div>

  <p style="color:#6c757d;font-size:.85rem;">
    📍 Pont-de-Buis, Bretagne  | 
    📧 contact@apero-bretagne.fr  | 
    📞 +33 2 98 XX XX XX
  </p>
</div>