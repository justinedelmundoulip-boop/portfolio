
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- HERO SECTION -->
<section id="home" class="hero-section">
    <div class="container">

        <div class="hero-content">

            <span class="hero-badge">
                INFORMATION SYSTEMS STUDENTS
            </span>

            <h1>
                Two Minds. <span>One Vision.</span>
            </h1>

            <p>
                We are Justine Ulip and Emmanuel Garcia,
                Information Systems students passionate about
                technology, innovation, and creating meaningful
                digital experiences.
            </p>

            <div class="hero-buttons">
                <a href="#about" class="btn btn-purple">
                    Discover Our Story
                </a>

                <a href="#projects" class="btn btn-outline-light">
                    View Our Projects
                </a>
            </div>

            <div class="hero-stats">
                <div>
                    <h3>02</h3>
                    <small>Team Members</small>
                </div>

                <div>
                    <h3>04</h3>
                    <small>Technical Skills</small>
                </div>

                <div>
                    <h3>01</h3>
                    <small>Capstone Project</small>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ABOUT US -->
<section id="about" class="section-padding">
    <div class="container">

        <div class="section-title">
            <span>GET TO KNOW US</span>
            <h2>About <span>Us</span></h2>
            <p>
                Meet the people behind this portfolio.
            </p>
        </div>

        <div class="row g-4">

            <?php foreach ($members as $member): ?>

                <div class="col-md-6">

                    <div class="profile-card">

                    <div class="profile-avatar">
    <?php if ($member['name'] === 'Justine Ulip'): ?>
        <img src="<?= base_url('assets/image/justine.png') ?>" alt="Justine Ulip">
    <?php else: ?>
        <img src="<?= base_url('assets/image/emman.png') ?>" alt="Emmanuel Garcia">
    <?php endif; ?>
</div>

                        <h3><?= esc($member['name']) ?></h3>

                        <p class="profile-role">
                            <?= esc($member['role']) ?>
                        </p>

                        <p class="profile-bio">
                            <?= esc($member['bio']) ?>
                        </p>

                        <h5>My Interests</h5>

                        <ul>
                            <?php foreach ($member['interests'] as $interest): ?>
                                <li><?= esc($interest) ?></li>
                            <?php endforeach; ?>
                        </ul>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>


<!-- SKILLS -->
<section id="skills" class="section-padding dark-section">
    <div class="container">

        <div class="section-title">
            <span>OUR CAPABILITIES</span>
            <h2>Technical <span>Skills</span></h2>
            <p>
                Technologies we are learning and developing.
            </p>
        </div>

        <div class="row g-4">

            <?php
            $skills = [
                [
                    'name' => 'HTML',
                    'description' => 'Building structured web pages.'
                ],
                [
                    'name' => 'CSS',
                    'description' => 'Designing responsive interfaces.'
                ],
                [
                    'name' => 'JavaScript',
                    'description' => 'Creating interactive experiences.'
                ],
                [
                    'name' => 'PHP',
                    'description' => 'Developing dynamic web applications.'
                ]
            ];
            ?>

            <?php foreach ($skills as $skill): ?>

                <div class="col-6 col-lg-3">

                    <div class="skill-card">

                        <div class="skill-icon">
                            &lt;/&gt;
                        </div>

                        <h4><?= esc($skill['name']) ?></h4>

                        <p>
                            <?= esc($skill['description']) ?>
                        </p>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>
    </div>
</section>


<!-- PROJECTS -->
<section id="projects" class="section-padding">
    <div class="container">

        <div class="section-title">
            <span>OUR WORK</span>
            <h2>Featured <span>Project</span></h2>
            <p>
                A project focused on improving student information management.
            </p>
        </div>

        <div class="project-card">

            <div class="project-status">
                ● <?= esc($project['status']) ?> PROJECT
            </div>

            <h3><?= esc($project['name']) ?></h3>

            <p>
                <?= esc($project['description']) ?>
            </p>

            <div class="project-tags">
                <span>Information Systems</span>
                <span>Web-Based System</span>
                <span>Capstone Project</span>
            </div>

        </div>

    </div>
</section>


<!-- CAREER GOALS -->
<section id="goals" class="section-padding dark-section">
    <div class="container">

        <div class="section-title">
            <span>OUR FUTURE</span>
            <h2>Career <span>Goals</span></h2>
            <p>
                Our aspirations as future technology professionals.
            </p>
        </div>

        <div class="row g-4">

            <?php foreach ($members as $member): ?>

                <div class="col-md-6">

                    <div class="goal-card">

                        <h3><?= esc($member['name']) ?></h3>

                        <p>Future Career Aspirations</p>

                        <?php foreach ($member['goals'] as $goal): ?>

                            <div class="goal-item">
                                <span>↗</span>
                                <?= esc($goal) ?>
                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>


<!-- CONTACT -->
<section id="contact" class="section-padding contact-section">
    <div class="container text-center">

        <span class="section-label">GET IN TOUCH</span>

        <h2>
            Let's Build Something<br>
            <span>Great Together.</span>
        </h2>

        <p>
            We are open to collaboration, learning opportunities,
            and connecting with people who share our passion for technology.
        </p>

        <div class="hero-buttons justify-content-center">
            <?php foreach ($members as $member): ?>
                <a
                    href="<?= esc($member['facebook'], 'attr') ?>"
                    class="btn btn-purple"
                    target="_blank"
                    rel="noopener noreferrer">
                    <?= esc($member['name']) ?> on Facebook
                </a>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<?= $this->endSection() ?>
