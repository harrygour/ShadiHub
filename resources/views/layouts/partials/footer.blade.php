<footer class="footer">
    <div class="footer-container">

        <!-- LEFT LINKS -->
        <div class="footer-links">
            <a href="#">About</a>
            <a href="#">Privacy</a>
            <a href="#">Terms</a>
            <a href="#">Disclaimer</a>
            <a href="#">Contact</a>
        </div>

        <!-- RIGHT INFO -->
        <div class="footer-info">
            <span>SmartSchoolERP v1.0.0</span>
            <span class="dot">•</span>
            <span>Build 2026.01</span>
            <span class="dot">•</span>
            <span>© 2026</span>
        </div>

    </div>
</footer>

<style>
    /* ===== FOOTER ===== */
.footer {
    background: #ffffff;
    border-top: 1px solid #e5e7eb;
    padding: 12px 20px;
    margin-top: 40px;
}

.footer-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    font-size: 13px;
    color: #6b7280;
}

/* LINKS */
.footer-links a {
    margin-right: 14px;
    text-decoration: none;
    color: #6b7280;
    transition: 0.2s;
}

.footer-links a:hover {
    color: #2563eb;
}

/* RIGHT */
.footer-info {
    display: flex;
    align-items: center;
    gap: 6px;
}

.footer-info .dot {
    opacity: 0.5;
}

/* ===== MOBILE ===== */
@media (max-width: 768px){

    .footer-container {
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 6px;
    }

    .footer-links {
        margin-bottom: 5px;
    }

}
</style>