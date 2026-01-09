<template>
    <header class="navbar">
        <div class="container">
            <div class="logo">
                ⚽ كورة <span class="highlight">لايف</span>
            </div>

            <nav class="nav-links">
                <a href="/" class="active">الرئيسية</a>
                <a href="/matches-list" class="active">المباريات</a>
                <a href="/news-list" class="active">الأخبار</a>
            </nav>

        </div>
    </header>
</template>

<style scoped>
.navbar {
    background-color: #1a1a2e; /* لون كحلي غامق */
    color: white;
    padding: 15px 0;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    position: sticky; /* يفضل ثابت فوق وانت بتعمل سكرول */
    top: 0;
    z-index: 1000;
}
.container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.logo {
    font-size: 24px;
    font-weight: 900;
    letter-spacing: -1px;
}
.highlight {
    color: #27ae60; /* اللون الأخضر المميز */
}
.nav-links a {
    color: #b0b0c0;
    text-decoration: none;
    margin-left: 20px;
    font-weight: 600;
    transition: 0.3s;
}
.nav-links a:hover, .nav-links a.active {
    color: white;
}
.login-btn {
    background: #27ae60;
    color: white;
    padding: 8px 15px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
}
</style>
