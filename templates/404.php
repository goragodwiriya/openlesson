<?php
/** @var string $language */
/** @var \App\Http\Request $request */
; ?>
<section class="error">
    <div class="error-card">
        <i class="bi bi-compass"></i>
        <h2>Page not found</h2>
        <p>The page you were looking for doesn’t exist or may have been moved.</p>
        <a class="btn" href="<?=htmlspecialchars($request->urlFor(''), ENT_QUOTES, 'UTF-8');?>">
            <i class="bi bi-arrow-left"></i> กลับหน้าแรก
        </a>
    </div>
</section>
