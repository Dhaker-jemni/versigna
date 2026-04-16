<!-- ===== CONTACT HERO ===== -->
<section class="hero" style="min-height: auto; padding: 160px 0 80px;">
    <div class="hero-bg">
        <div class="hero-orb hero-orb-1"></div>
    </div>
    <div class="container">
        <div class="text-center reveal" style="position: relative; z-index: 2;">
            <div class="section-badge"><i class="fas fa-envelope"></i> Contact</div>
            <h1 class="section-title" style="font-size: clamp(2rem, 4vw, 3.2rem);">
                Demandez votre <span class="highlight">démo gratuite</span>
            </h1>
            <p class="section-subtitle mx-auto">Nos experts en cybersécurité vous montreront comment IdentiGuard peut protéger votre organisation en moins de 30 minutes.</p>
        </div>
    </div>
</section>

<!-- ===== CONTACT FORM ===== -->
<section class="contact-section" id="contact-form">
    <div class="container">
        <div class="contact-wrapper">
            <!-- Left: Info -->
            <div class="contact-info reveal">
                <h3>Parlons de votre <span class="highlight">sécurité</span></h3>
                <p>Que vous soyez une banque, une grande entreprise ou une personnalité publique, nous avons une solution adaptée à vos besoins spécifiques. Remplissez le formulaire et un expert vous recontactera sous 24h.</p>

                <div class="contact-detail">
                    <div class="contact-detail-icon"><i class="fas fa-envelope"></i></div>
                    <span>contact@identiguard.com</span>
                </div>
                <div class="contact-detail">
                    <div class="contact-detail-icon"><i class="fas fa-phone"></i></div>
                    <span>+33 1 23 45 67 89</span>
                </div>
                <div class="contact-detail">
                    <div class="contact-detail-icon"><i class="fas fa-location-dot"></i></div>
                    <span>42 Avenue des Champs-Élysées, 75008 Paris</span>
                </div>
                <div class="contact-detail">
                    <div class="contact-detail-icon"><i class="fas fa-clock"></i></div>
                    <span>Lun – Ven : 9h00 – 18h00 (CET)</span>
                </div>

                <!-- Trust badges -->
                <div style="margin-top: 36px; display: flex; gap: 16px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: var(--radius-sm); background: rgba(16,185,129,.08); border: 1px solid rgba(16,185,129,.2); font-size: .8rem; color: var(--accent-green);">
                        <i class="fas fa-shield-check"></i> Certifié ISO 27001
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: var(--radius-sm); background: rgba(59,130,246,.08); border: 1px solid rgba(59,130,246,.2); font-size: .8rem; color: var(--accent-blue);">
                        <i class="fas fa-lock"></i> Conforme RGPD
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: var(--radius-sm); background: rgba(139,92,246,.08); border: 1px solid rgba(139,92,246,.2); font-size: .8rem; color: var(--accent-purple);">
                        <i class="fas fa-award"></i> Made in France
                    </div>
                </div>
            </div>

            <!-- Right: Form -->
            <div class="reveal">
                <?php
                // Display success/error message if returned from processing
                if (isset($_GET['status'])) {
                    if ($_GET['status'] === 'success') {
                        echo '<div class="form-message success"><i class="fas fa-check-circle"></i> Merci ! Votre demande a été envoyée avec succès. Notre équipe vous recontactera sous 24h.</div>';
                    } elseif ($_GET['status'] === 'error') {
                        $errorMsg = isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : 'Une erreur est survenue.';
                        echo '<div class="form-message error"><i class="fas fa-exclamation-circle"></i> ' . $errorMsg . '</div>';
                    }
                }
                ?>
                <form class="contact-form" id="contactForm" action="backend/process_contact.php" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nom"><i class="fas fa-user"></i> Nom complet *</label>
                            <input type="text" id="nom" name="nom" placeholder="Jean Dupont" required>
                        </div>
                        <div class="form-group">
                            <label for="entreprise"><i class="fas fa-building"></i> Entreprise</label>
                            <input type="text" id="entreprise" name="entreprise" placeholder="Nom de votre entreprise">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email"><i class="fas fa-envelope"></i> Email professionnel *</label>
                            <input type="email" id="email" name="email" placeholder="jean.dupont@entreprise.com" required>
                        </div>
                        <div class="form-group">
                            <label for="telephone"><i class="fas fa-phone"></i> Téléphone</label>
                            <input type="tel" id="telephone" name="telephone" placeholder="+33 6 12 34 56 78">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="secteur"><i class="fas fa-industry"></i> Secteur d'activité *</label>
                        <select id="secteur" name="secteur" required>
                            <option value="" disabled selected>Sélectionnez votre secteur</option>
                            <option value="banque">Banque & Finance</option>
                            <option value="entreprise">Grande Entreprise</option>
                            <option value="personnalite">Personnalité Publique / Média</option>
                            <option value="gouvernement">Gouvernement / Administration</option>
                            <option value="tech">Technologie / SaaS</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message"><i class="fas fa-comment-dots"></i> Décrivez votre besoin *</label>
                        <textarea id="message" name="message" placeholder="Parlez-nous de votre contexte, vos enjeux de sécurité, et ce que vous recherchez..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary form-submit" id="submitContact">
                        <i class="fas fa-paper-plane"></i> Envoyer ma Demande
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
