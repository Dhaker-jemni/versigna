<!-- ===== TECHNOLOGY HERO ===== -->
<section class="hero" style="min-height: auto; padding: 160px 0 80px;">
    <div class="hero-bg">
        <div class="hero-orb hero-orb-1"></div>
        <div class="hero-orb hero-orb-3"></div>
    </div>
    <div class="container">
        <div class="text-center reveal" style="position: relative; z-index: 2;">
            <div class="section-badge"><i class="fas fa-microchip"></i> Notre Technologie</div>
            <h1 class="section-title" style="font-size: clamp(2rem, 4vw, 3.2rem);">
                Comment IdentiGuard <span class="highlight">détecte et neutralise</span> les deepfakes
            </h1>
            <p class="section-subtitle mx-auto">Notre plateforme combine quatre couches de protection complémentaires pour garantir l'authenticité de chaque interaction numérique — en moins de 200 millisecondes.</p>
        </div>
    </div>
</section>

<!-- ===== TECH DEEP DIVE ===== -->
<section class="tech-section" id="tech-details">
    <div class="container">
        <div class="text-center reveal">
            <div class="section-badge"><i class="fas fa-layer-group"></i> Les 4 Piliers</div>
            <h2 class="section-title">Architecture de <span class="highlight">Protection</span></h2>
        </div>

        <div class="tech-grid">
            <!-- PILLAR 1 -->
            <div class="tech-card reveal">
                <div class="step-number">01</div>
                <div class="feature-icon blue"><i class="fas fa-face-viewfinder"></i></div>
                <h3>Liveness Detection (Détection du Vivant)</h3>
                <p>Au lieu d'une simple reconnaissance faciale statique, notre système demande à l'utilisateur d'effectuer des <strong>micro-actions aléatoires</strong> en temps réel : cligner des yeux, tourner la tête, prononcer un mot spécifique.</p>
                <p style="margin-top: 12px;">Les modèles de deepfake actuels peinent à maintenir une cohérence parfaite lors de mouvements imprévus. Notre IA analyse :</p>
                <div class="tech-tags">
                    <span class="tech-tag">Mouvements oculaires</span>
                    <span class="tech-tag">Texture de la peau</span>
                    <span class="tech-tag">Clignements naturels</span>
                    <span class="tech-tag">Micro-expressions</span>
                    <span class="tech-tag">Depth Mapping 3D</span>
                </div>
            </div>

            <!-- PILLAR 2 -->
            <div class="tech-card reveal">
                <div class="step-number">02</div>
                <div class="feature-icon cyan"><i class="fas fa-fingerprint"></i></div>
                <h3>Signatures Cryptographiques (Watermarking Digital)</h3>
                <p>Chaque flux vidéo ou audio certifié par IdentiGuard reçoit une <strong>signature numérique unique et invisible</strong>. Ce « hash cryptographique » agit comme un sceau de notaire numérique.</p>
                <p style="margin-top: 12px;">Si un pirate intercepte et tente de modifier le contenu (changer le visage, la voix), la signature est <strong>instantanément brisée</strong> et le système d'alerte s'active chez le destinataire.</p>
                <div class="tech-tags">
                    <span class="tech-tag">SHA-256</span>
                    <span class="tech-tag">PKI Infrastructure</span>
                    <span class="tech-tag">Blockchain Timestamping</span>
                    <span class="tech-tag">Invisible Watermark</span>
                </div>
            </div>

            <!-- PILLAR 3 -->
            <div class="tech-card reveal">
                <div class="step-number">03</div>
                <div class="feature-icon green"><i class="fas fa-shield-check"></i></div>
                <h3>Protocole Challenge-Response</h3>
                <p>Pour les communications critiques (ex : validation d'un virement important), la plateforme génère un <strong>défi instantané et aléatoire</strong> envoyé sur un canal secondaire sécurisé.</p>
                <p style="margin-top: 12px;">Le dirigeant reçoit une notification sur son <strong>application mobile certifiée</strong> lui demandant de valider via empreinte digitale ou clé privée. Sans cette validation « hors bande », la voix au téléphone est considérée comme suspecte.</p>
                <div class="tech-tags">
                    <span class="tech-tag">Multi-Factor Auth</span>
                    <span class="tech-tag">Out-of-Band Verification</span>
                    <span class="tech-tag">Biometric Confirmation</span>
                    <span class="tech-tag">Zero-Knowledge Proof</span>
                </div>
            </div>

            <!-- PILLAR 4 -->
            <div class="tech-card reveal">
                <div class="step-number">04</div>
                <div class="feature-icon purple"><i class="fas fa-brain"></i></div>
                <h3>Détection d'Artefacts par IA</h3>
                <p>Notre « IA miroir » est entraînée <strong>uniquement pour traquer les erreurs</strong> des autres IA génératives. Elle analyse en temps réel les incohérences numériques invisibles à l'œil nu :</p>
                <p style="margin-top: 12px;"><strong>Points d'analyse :</strong> micro-pixels aberrants, désynchronisation labiale (décalage entre le son et le mouvement des lèvres), reflets incohérents dans les yeux, artefacts de compression spécifiques aux GAN et modèles de diffusion.</p>
                <div class="tech-tags">
                    <span class="tech-tag">GAN Detection</span>
                    <span class="tech-tag">Lip-Sync Analysis</span>
                    <span class="tech-tag">Pixel Forensics</span>
                    <span class="tech-tag">Eye Reflection Check</span>
                    <span class="tech-tag">Spectral Analysis</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== PROCESS FLOW ===== -->
<section class="features-section" style="background: var(--bg-secondary);">
    <div class="container">
        <div class="text-center reveal">
            <div class="section-badge"><i class="fas fa-diagram-project"></i> Processus</div>
            <h2 class="section-title">Vérification en <span class="highlight">3 étapes</span></h2>
            <p class="section-subtitle mx-auto">Un processus simple pour l'utilisateur, extrêmement sophistiqué sous le capot.</p>
        </div>

        <div class="features-grid" style="grid-template-columns: repeat(3, 1fr); margin-top: 50px;">
            <div class="feature-card reveal" style="text-align: center;">
                <div class="feature-icon blue" style="margin: 0 auto 20px;"><i class="fas fa-plug-circle-check"></i></div>
                <h3>1. Intégration</h3>
                <p>Connectez IdentiGuard à vos systèmes de communication existants (Teams, Zoom, téléphonie IP) via notre API ou SDK.</p>
            </div>
            <div class="feature-card reveal" style="text-align: center;">
                <div class="feature-icon cyan" style="margin: 0 auto 20px;"><i class="fas fa-user-shield"></i></div>
                <h3>2. Enrôlement</h3>
                <p>Chaque utilisateur certifié enregistre son empreinte biométrique et sa clé cryptographique sur l'application sécurisée IdentiGuard.</p>
            </div>
            <div class="feature-card reveal" style="text-align: center;">
                <div class="feature-icon green" style="margin: 0 auto 20px;"><i class="fas fa-circle-check"></i></div>
                <h3>3. Protection Active</h3>
                <p>À chaque appel ou visioconférence, l'identité est vérifiée silencieusement. Une alerte est levée uniquement en cas de menace détectée.</p>
            </div>
        </div>
    </div>
</section>
