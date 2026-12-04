<div class="banner-carousel-wrapper" id="homeBannerCarousel">
    <div class="banner-track" id="bannerTrack">
        <!-- Slide 1: Primary Brand Banner -->
        <div class="banner-slide slide-1">
            <div class="banner-badge">Academic Assessment System</div>
            <div class="banner-title">
                <span class="brand-middle-title">SMART QI</span>
                <span class="banner-subtitle-main">Online Examination System</span>
            </div>
            <p class="banner-desc">
                Participate in timed academic examinations, evaluate domain knowledge, and review instant performance scorecards.
            </p>
            <div class="banner-actions">
                <a href="<?= BASE_URL ?>/student/quizzes" class="btn btn-primary btn-lg">Browse Available Exams</a>
                <a href="<?= BASE_URL ?>/leaderboard" class="btn btn-secondary btn-lg" style="background: #ffffff; color: #0f172a; border-color: #ffffff;">View Leaderboard</a>
                <?php if (!Session::get('user')): ?>
                    <a href="<?= BASE_URL ?>/login" class="btn btn-outline btn-lg" style="color: #ffffff; border-color: rgba(255,255,255,0.45);">Student Login</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Slide 2: Performance & Accuracy Analytics -->
        <div class="banner-slide slide-2">
            <div class="banner-badge">Real-Time Precision &amp; Feedback</div>
            <div class="banner-title">
                <span class="brand-middle-title">SMART QI</span>
                <span class="banner-subtitle-main">Performance &amp; Accuracy Analytics</span>
            </div>
            <p class="banner-desc">
                Evaluate your speed, review in-depth question explanations, and calculate net score with negative marking penalty analysis.
            </p>
            <div class="banner-actions">
                <a href="<?= BASE_URL ?>/leaderboard" class="btn btn-primary btn-lg" style="background: linear-gradient(135deg, #059669 0%, #0d9488 100%); border: none; color: #ffffff;">Check Leaderboard Ranking</a>
                <a href="<?= BASE_URL ?>/student/quizzes" class="btn btn-secondary btn-lg" style="background: #ffffff; color: #0f172a; border-color: #ffffff;">Start a Quiz</a>
            </div>
        </div>

        <!-- Slide 3: Verified Academic Certificates -->
        <div class="banner-slide slide-3">
            <div class="banner-badge">Official Credentials</div>
            <div class="banner-title">
                <span class="brand-middle-title">SMART QI</span>
                <span class="banner-subtitle-main">Verified Academic Certificates</span>
            </div>
            <p class="banner-desc">
                Attain passing grades to earn verifiable certificates with unique credential IDs and instant online verification.
            </p>
            <div class="banner-actions">
                <?php if (Session::get('user')): ?>
                    <a href="<?= BASE_URL ?>/student/results" class="btn btn-primary btn-lg" style="background: linear-gradient(135deg, #d97706 0%, #ea580c 100%); border: none; color: #ffffff; font-weight: 800;">My Certificates &amp; Scores</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/register" class="btn btn-primary btn-lg" style="background: linear-gradient(135deg, #d97706 0%, #ea580c 100%); border: none; color: #ffffff; font-weight: 800;">Create Free Account</a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/student/quizzes" class="btn btn-secondary btn-lg" style="background: #ffffff; color: #0f172a; border-color: #ffffff;">Explore Exam Catalog</a>
            </div>
        </div>
    </div>

    <!-- Navigation Arrows -->
    <button type="button" class="banner-nav-btn prev" id="bannerPrevBtn" aria-label="Previous Slide">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
    </button>
    <button type="button" class="banner-nav-btn next" id="bannerNextBtn" aria-label="Next Slide">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
    </button>

    <!-- Dot Indicators -->
    <div class="banner-dots" id="bannerDots">
        <button type="button" class="banner-dot active" data-index="0" aria-label="Slide 1"></button>
        <button type="button" class="banner-dot" data-index="1" aria-label="Slide 2"></button>
        <button type="button" class="banner-dot" data-index="2" aria-label="Slide 3"></button>
    </div>
</div>

<div style="display: flex; justify-content: space-between; align-items: center; margin: 2rem 0 1.25rem; flex-wrap: wrap; gap: 0.75rem;">
    <div>
        <h2 style="font-size: 1.35rem; font-weight: 800; color: var(--text-primary); margin: 0;">Available Examinations</h2>
        <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0.2rem 0 0;">Select an exam to begin testing</p>
    </div>
    <div style="width: 260px; max-width: 100%;">
        <input type="text" id="homeSearchInput" class="form-control" placeholder="Search exams..." onkeyup="filterHomeExams()" style="padding: 0.55rem 0.85rem; font-size: 0.88rem;">
    </div>
</div>

<div class="quiz-grid" id="homeQuizGrid">
    <?php if (!empty($quizzes)): ?>
        <?php foreach ($quizzes as $q): ?>
            <div class="quiz-card home-quiz-card">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <span class="quiz-card-category quiz-cat"><?= htmlspecialchars($q['category'] ?? 'General') ?></span>
                        <span class="badge badge-indigo" style="font-size: 0.72rem;"><?= htmlspecialchars($q['difficulty'] ?? 'Intermediate') ?></span>
                    </div>
                    
                    <h3 class="quiz-card-title quiz-title"><?= htmlspecialchars($q['title']) ?></h3>
                    
                    <p class="quiz-card-desc quiz-desc">
                        <?= !empty($q['description']) ? htmlspecialchars($q['description']) : 'Curated assessment covering essential principles and core competencies.' ?>
                    </p>
                </div>

                <div>
                    <div class="quiz-meta-row">
                        <div class="quiz-meta-item">
                            <span><?= (int)$q['question_count'] ?> Questions</span>
                        </div>
                        <div class="quiz-meta-item">
                            <span><?= (int)$q['duration_minutes'] ?> Mins</span>
                        </div>
                        <div class="quiz-meta-item">
                            <span>Pass: <?= (float)$q['pass_percentage'] ?>%</span>
                        </div>
                    </div>

                    <div style="margin-top: 1.25rem;">
                        <?php if ((int)$q['question_count'] > 0): ?>
                            <a href="<?= BASE_URL ?>/exam/take?id=<?= $q['id'] ?>" class="btn btn-primary" style="width: 100%;">
                                Start Exam
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary" style="width: 100%; opacity: 0.6;" disabled>Draft (No Questions)</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: var(--surface); border-radius: var(--radius-lg); border: 1px dashed var(--surface-border);">
            <p style="color: var(--text-muted); font-size: 1rem;">No published exams available at the moment.</p>
        </div>
    <?php endif; ?>
</div>

<script>
// Live Search Filter for Available Exams
function filterHomeExams() {
    const q = document.getElementById('homeSearchInput').value.toLowerCase().trim();
    document.querySelectorAll('.home-quiz-card').forEach(card => {
        const title = card.querySelector('.quiz-title')?.textContent.toLowerCase() || '';
        const desc = card.querySelector('.quiz-desc')?.textContent.toLowerCase() || '';
        const cat = card.querySelector('.quiz-cat')?.textContent.toLowerCase() || '';
        if (title.includes(q) || desc.includes(q) || cat.includes(q)) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}

// Automatic Smooth Multi-Banner Slider Controller
(function() {
    const track = document.getElementById('bannerTrack');
    const dots = document.querySelectorAll('.banner-dot');
    const prevBtn = document.getElementById('bannerPrevBtn');
    const nextBtn = document.getElementById('bannerNextBtn');
    const wrapper = document.getElementById('homeBannerCarousel');
    if (!track) return;

    let currentIndex = 0;
    const totalSlides = 3;
    let autoSlideInterval = null;

    function goToSlide(index) {
        currentIndex = (index + totalSlides) % totalSlides;
        const offsetPercent = -(currentIndex * (100 / totalSlides));
        track.style.transform = `translateX(${offsetPercent}%)`;
        
        dots.forEach((dot, idx) => {
            if (idx === currentIndex) {
                dot.classList.add('active');
            } else {
                dot.classList.remove('active');
            }
        });
    }

    function nextSlide() {
        goToSlide(currentIndex + 1);
    }

    function prevSlide() {
        goToSlide(currentIndex - 1);
    }

    function startAutoSlide() {
        stopAutoSlide();
        autoSlideInterval = setInterval(nextSlide, 4500);
    }

    function stopAutoSlide() {
        if (autoSlideInterval) {
            clearInterval(autoSlideInterval);
            autoSlideInterval = null;
        }
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            nextSlide();
            startAutoSlide();
        });
    }
    if (prevBtn) {
        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            prevSlide();
            startAutoSlide();
        });
    }

    dots.forEach(dot => {
        dot.addEventListener('click', function(e) {
            e.preventDefault();
            const idx = parseInt(this.getAttribute('data-index'), 10);
            goToSlide(idx);
            startAutoSlide();
        });
    });

    if (wrapper) {
        wrapper.addEventListener('mouseenter', stopAutoSlide);
        wrapper.addEventListener('mouseleave', startAutoSlide);

        // Touch gesture navigation for mobile / responsive
        let touchStartX = 0;
        let touchEndX = 0;
        wrapper.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
            stopAutoSlide();
        }, { passive: true });

        wrapper.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            if (touchStartX - touchEndX > 50) {
                nextSlide();
            } else if (touchEndX - touchStartX > 50) {
                prevSlide();
            }
            startAutoSlide();
        }, { passive: true });
    }

    // Initialize Auto-slide
    startAutoSlide();
})();
</script>
