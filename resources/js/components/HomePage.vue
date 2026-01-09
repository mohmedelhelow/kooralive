<template>
    <div class="home-wrapper">

        <div class="hero-section">
            <div class="hero-content">
                <h1>أهلاً بك في كورة بلس ⚽</h1>
                <p>تابع نتائج مباريات اليوم وأحدث أخبار الكرة العالمية لحظة بلحظة.</p>
            </div>
        </div>

        <div class="section-header">
            <div class="title-box">
                <span class="fire-icon">🔥</span>
                <h2>مباريات اليوم</h2>
            </div>
            <a href="/matches-list" class="more-link">جدول المباريات <i class="fas fa-arrow-left"></i></a>
        </div>

        <div v-if="loadingMatches" class="matches-scroller">
            <div v-for="n in 4" :key="n" class="skeleton-match-card"></div>
        </div>

        <div v-else class="matches-scroller">
            <div v-if="matches.length === 0" class="no-data-msg">
                لا توجد مباريات هامة اليوم
            </div>

            <div v-for="match in matches" :key="match.id" class="mini-match-card">

    <div class="match-status-bar">
        <span v-if="isLive(match.status)" class="status-badge live">
            مباشر {{ match.minute }}'
        </span>

        <span v-else-if="isFinished(match.status)" class="status-badge finished">
            انتهت
        </span>

        <span v-else class="status-badge time">
            {{ formatTime(match.match_time) }}
        </span>
    </div>

    <div class="teams-container">
        <div class="team-block">
            <img :src="match.home_logo || defaultLogo" class="team-logo" alt="home">
            <span class="team-name">{{ match.home_team }}</span>
        </div>

        <div class="score-block">
            <template v-if="isFinished(match.status) || isLive(match.status)">
                <span class="score-num">{{ match.home_score }}</span>
                <span class="score-divider">-</span>
                <span class="score-num">{{ match.away_score }}</span>
            </template>

            <span v-else class="vs-text">VS</span>
        </div>

        <div class="team-block">
            <img :src="match.away_logo || defaultLogo" class="team-logo" alt="away">
            <span class="team-name">{{ match.away_team }}</span>
        </div>
    </div>

    <div class="league-footer">
        {{ match.league_name }}
    </div>
</div>
        </div>

        <div class="section-header" style="margin-top: 40px;">
            <div class="title-box">
                <span class="news-icon">📰</span>
                <h2>أحدث العناوين</h2>
            </div>
        </div>

        <div v-if="loadingPosts" class="news-grid">
            <div v-for="n in 3" :key="n" class="skeleton-news-card">
                <div class="sk-img"></div>
                <div class="sk-text"></div>
                <div class="sk-text short"></div>
            </div>
        </div>

        <div v-else class="news-grid">
            <div v-for="post in posts" :key="post.id" class="news-card">
                <div class="card-image-wrapper">
                    <img :src="post.image || defaultNewsImg" class="news-img" loading="lazy">
                    <span class="category-tag">{{ post.category }}</span>
                </div>

                <div class="card-body">
                    <span class="post-date">{{ formatDate(post.created_at) }}</span>
                    <h3 class="post-title">
                        <a :href="'/news/' + post.slug">{{ post.title }}</a>
                    </h3>
                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const matches = ref([]);
const posts = ref([]);
const loadingMatches = ref(true);
const loadingPosts = ref(true);

const defaultLogo = 'https://via.placeholder.com/50x50?text=Team';
const defaultNewsImg = 'https://via.placeholder.com/600x400?text=Kora+Plus';

// 1️⃣ دالة التوقيت المحلي (نفس اللي استخدمناها قبل كده)
const getLocalYMD = (date) => {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
};

const isLive = (status) => ['IN_PLAY', '1H', '2H', 'HT', 'ET', 'P'].includes(status);
const isFinished = (status) => ['FT', 'FINISHED', 'AET', 'PEN'].includes(status);

const formatTime = (dateString) => {
    if (!dateString) return '--:--';
    // دي هتظبط الوقت تلقائي حسب توقيت جهاز المستخدم
    return new Date(dateString).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });
};

const formatDate = (dateString) => {
    if (!dateString) return '';
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('ar-EG', options);
};

const fetchData = async () => {
    // 2️⃣ حساب تاريخ اليوم محلياً
    const todayDate = getLocalYMD(new Date());

    // جلب المباريات مع تحديد التاريخ
    try {
        // 👇 التعديل هنا: بعتنا التاريخ في الرابط عشان نضمن يجيب مباريات يومنا الحالي
        const matchesRes = await fetch(`/api/matches?date=${todayDate}`);
        if(matchesRes.ok) matches.value = await matchesRes.json();
    } catch (e) { console.error(e); } finally { loadingMatches.value = false; }

    // جلب الأخبار (مفيش تغيير هنا)
    try {
        const postsRes = await fetch('/api/posts');
        if(postsRes.ok) posts.value = await postsRes.json();
    } catch (e) { console.error(e); } finally { loadingPosts.value = false; }
};

onMounted(() => {
    fetchData();
});
</script>

<style scoped>
/* إعدادات عامة */
.home-wrapper {
    max-width: 1000px;
    margin: 0 auto;
    padding: 20px;
    font-family: 'Cairo', sans-serif;
    color: #2d3436;
}

/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364); /* تدرج لوني فخم */
    color: white;
    padding: 40px 20px;
    border-radius: 20px;
    text-align: center;
    margin-bottom: 35px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}
.hero-content h1 { margin: 0 0 10px; font-weight: 900; letter-spacing: -1px; }
.hero-content p { margin: 0; opacity: 0.9; font-size: 1.1rem; }

/* العناوين */
.section-header {
    display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;
}
.title-box { display: flex; align-items: center; gap: 10px; }
.title-box h2 { font-size: 1.4rem; font-weight: 800; margin: 0; color: #2d3436; }
.more-link {
    color: #27ae60; text-decoration: none; font-weight: 700; font-size: 0.9rem;
    transition: 0.3s;
}
.more-link:hover { color: #219150; transform: translateX(-5px); }

/* --- سكرول المباريات --- */
.matches-scroller {
    display: flex; gap: 15px; overflow-x: auto; padding: 10px 5px 25px;
    scrollbar-width: none; /* Firefox */
}
.matches-scroller::-webkit-scrollbar { display: none; /* Chrome */ }

.mini-match-card {
    min-width: 260px;
    background: white;
    border-radius: 16px;
    padding: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    border: 1px solid #f1f2f6;
    transition: transform 0.3s, box-shadow 0.3s;
    display: flex; flex-direction: column; justify-content: space-between;
}
.mini-match-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }

.match-status-bar { text-align: center; margin-bottom: 15px; font-size: 0.8rem; font-weight: 700; }
.status-badge { padding: 4px 12px; border-radius: 20px; display: inline-block; }
.live { background: #ffeaea; color: #e74c3c; animation: pulse 2s infinite; }
.finished { background: #dfe6e9; color: #636e72; }
.time { background: #f1f2f6; color: #2d3436; }

.teams-container { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
.team-block { display: flex; flex-direction: column; align-items: center; width: 35%; text-align: center; }
.team-logo { width: 45px; height: 45px; object-fit: contain; margin-bottom: 8px; }
.team-name { font-size: 0.85rem; font-weight: 700; color: #2d3436; line-height: 1.3; }

.score-block { font-weight: 900; font-size: 1.4rem; color: #2d3436; display: flex; gap: 5px; }
.vs-text { font-size: 1.1rem; color: #b2bec3; font-weight: 800; }

.league-footer {
    text-align: center; font-size: 0.75rem; color: #b2bec3;
    border-top: 1px solid #f5f6fa; padding-top: 10px; font-weight: 600;
}

/* --- شبكة الأخبار --- */
.news-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px;
}

.news-card {
    background: white; border-radius: 16px; overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.06); transition: 0.3s; border: 1px solid #f1f2f6;
}
.news-card:hover { transform: translateY(-5px); }

.card-image-wrapper { position: relative; height: 180px; overflow: hidden; }
.news-img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
.news-card:hover .news-img { transform: scale(1.1); }

.category-tag {
    position: absolute; bottom: 10px; right: 10px;
    background: rgba(0,0,0,0.7); color: white;
    padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: bold;
}

.card-body { padding: 15px; }
.post-date { font-size: 0.75rem; color: #999; display: block; margin-bottom: 5px; }
.post-title { font-size: 1rem; line-height: 1.5; font-weight: 700; margin: 0; }
.post-title a { text-decoration: none; color: #2d3436; transition: 0.2s; }
.post-title a:hover { color: #27ae60; }

/* --- Skeleton Loading Animation (السر) --- */
.skeleton-match-card, .skeleton-news-card {
    background: #f0f2f5; border-radius: 16px; position: relative; overflow: hidden;
}
.skeleton-match-card { min-width: 260px; height: 160px; }
.skeleton-news-card { height: 300px; padding: 15px; display: flex; flex-direction: column; gap: 10px; }
.sk-img { height: 160px; background: #e0e0e0; border-radius: 10px; width: 100%; }
.sk-text { height: 15px; background: #e0e0e0; border-radius: 4px; width: 80%; }
.sk-text.short { width: 40%; }

/* تأثير اللمعان للحركة */
.skeleton-match-card::after, .skeleton-news-card::after, .sk-img::after, .sk-text::after {
    content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.5), transparent);
    animation: shimmer 1.5s infinite;
}

@keyframes shimmer { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }
@keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.6; } 100% { opacity: 1; } }

/* للموبايل */
@media (max-width: 600px) {
    .home-wrapper { padding: 15px; }
    .hero-content h1 { font-size: 1.5rem; }
    .mini-match-card { min-width: 240px; }
}
</style>
