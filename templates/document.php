<?php
/** @var \App\Docs\Document $document */
/** @var array $breadcrumbs */
/** @var string $language */
/** @var \App\Http\Request $request */
; ?>
<section class="doc-header">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
    <a href="<?=htmlspecialchars($request->urlFor(''), ENT_QUOTES, 'UTF-8');?>" class="home"><i class="bi bi-house-door"></i> หน้าแรก</a>
<?php foreach ($breadcrumbs as $crumb): ?>
    <span class="divider"><i class="bi bi-chevron-right"></i></span>
    <a href="<?=htmlspecialchars($crumb['url'], ENT_QUOTES, 'UTF-8');?>"><?=htmlspecialchars($crumb['title'], ENT_QUOTES, 'UTF-8');?></a>
<?php endforeach; ?>
    </nav>
</section>
<section class="doc-body">
    <div class="doc-content">
        <?=$document->content;?>
    </div>

    <!-- Social Sharing -->
    <div class="social-sharing">
        <h4 class="social-sharing-title">
            <i class="bi bi-share"></i> แชร์บทเรียนนี้
        </h4>
        <div class="social-buttons">
            <a href="#" class="social-btn facebook" data-share="facebook" title="แชร์ไปยัง Facebook">
                <i class="bi bi-facebook"></i>
                <span>Facebook</span>
            </a>
            <a href="#" class="social-btn twitter" data-share="twitter" title="แชร์ไปยัง X (Twitter)">
                <i class="bi bi-twitter-x"></i>
                <span>X (Twitter)</span>
            </a>
            <a href="#" class="social-btn line" data-share="line" title="แชร์ไปยัง LINE">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63h2.386c.346 0 .627.285.627.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.09-.51-.25l-2.443-3.317v2.94c0 .344-.279.629-.631.629-.346 0-.626-.285-.626-.629V8.108c0-.27.173-.51.43-.595.06-.023.136-.033.194-.033.195 0 .375.104.495.254l2.462 3.33V8.108c0-.345.282-.63.63-.63.345 0 .63.285.63.63v4.771zm-5.741 0c0 .344-.282.629-.631.629-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63.346 0 .628.285.628.63v4.771zm-2.466.629H4.917c-.345 0-.63-.285-.63-.629V8.108c0-.345.285-.63.63-.63.348 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.282.629-.629.629M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.038 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314"/>
                </svg>
                <span>LINE</span>
            </a>
            <a href="#" class="social-btn copy" data-share="copy" title="คัดลอกลิงก์">
                <i class="bi bi-link-45deg"></i>
                <span>คัดลอกลิงก์</span>
            </a>
        </div>
    </div>
</section>
<section class="doc-footer">
    <div class="doc-footer-card">
        <div>
            <h4><i class="bi bi-lightbulb"></i> เรียนจบบทนี้แล้ว?</h4>
            <p>ลองทำแบบฝึกหัดเพื่อทดสอบความเข้าใจ หรือไปบทถัดไปเลย!</p>
        </div>
        <a class="btn" href="<?=htmlspecialchars($request->urlFor(''), ENT_QUOTES, 'UTF-8');?>">
            <i class="bi bi-arrow-left"></i> กลับหน้าแรก
        </a>
    </div>
</section>
