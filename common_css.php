<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    /* 2. Import Fonts: เพิ่ม Inter สำหรับภาษาอังกฤษ และ Kanit สำหรับภาษาไทย */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Kanit:wght@300;400;700&display=swap');

    :root { 
        --navy-main: #1a237e; 
        --navy-hover: #0d47a1;
        --bg-light: #f8f9fa;
        /* บังคับ Inter ขึ้นก่อนเพื่อให้ตัวเลขและอังกฤษเปลี่ยน ส่วนไทยจะตกไปที่ Kanit อัตโนมัติ */
        --primary-font: 'Inter', 'Kanit', sans-serif;
    }

    /* 3. Global Font Reset */
    *, html, body, button, input, select, textarea, span, div, h1, h2, h3, h4, h5, h6 {
        font-family: var(--primary-font) !important;
        /* ปรับให้ตัวเลขมีความกว้างเท่ากัน ช่วยให้ตัวเลขในตารางเรียงกันตรงสวย */
        font-variant-numeric: tabular-nums;
    }

    /* 4. ป้องกันสัญลักษณ์ (Icons) หาย */
    .fas, .far, .fab, .fa, [class^="fa-"], [class*=" fa-"] {
        font-family: "Font Awesome 6 Free" !important;
        font-weight: 900 !important;
        display: inline-block !important;
    }

    body {
        background-color: var(--bg-light);
        color: #333;
        line-height: 1.6;
        -webkit-font-smoothing: antialiased; /* ทำให้ตัวหนังสือคมชัดขึ้นบน Mac/Chrome */
    }

    /* 5. Common Utility Classes */
    .text-navy { color: var(--navy-main) !important; }
    .bg-navy { background-color: var(--navy-main) !important; color: white !important; }
    
    .btn-navy { 
        background-color: var(--navy-main); 
        font-weight: 600;
        color: #ffffff; 
        border: none; 
        transition: all 0.3s ease;
        border-radius: 8px;
    }
    .btn-navy:hover { 
        background-color: var(--navy-hover); 
        color: #ffffff; 
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(26, 35, 126, 0.2);
    }

    /* 6. ตกแต่งตาราง Log และตัวเลข */
    table td {
        font-weight: 400;
    }
    /* บังคับให้เลข IP และเวลาดูเป็นระเบียบ */
    code {
        font-family: 'Inter', monospace !important;
        font-size: 0.85rem;
    }

    /* 7. ตกแต่ง Scrollbar */
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: #f1f1f1; }
    ::-webkit-scrollbar-thumb { background: var(--navy-main); border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: var(--navy-hover); }
</style>