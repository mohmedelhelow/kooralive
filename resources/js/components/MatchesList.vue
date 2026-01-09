<template>
    <div class="matches-wrapper">

        <div class="date-strip-container">
            <div class="date-strip">
                <button
                    v-for="day in dateList"
                    :key="day.fullDate"
                    @click="selectDate(day.fullDate)"
                    class="date-card"
                    :class="{ active: currentDate === day.fullDate }">
                    <span class="day-name">{{ day.name }}</span>
                    <span class="day-number">{{ day.number }}</span>
                </button>
            </div>
        </div>

        <div class="current-date-display">
            📅 مباريات: {{ formattedDateTitle }}
        </div>

        <div v-if="loading" class="loading-state">
            <div class="spinner"></div>
            <p>جاري جلب المباريات...</p>
        </div>

        <div v-else>
            <div class="filters-container">
                <div class="filters-scroll">
                    <button @click="currentFilter = 'LIVE'" class="filter-tab live-tab" :class="{ active: currentFilter === 'LIVE' }">
                        <span class="live-dot"></span> مباشر
                    </button>
                    <button @click="currentFilter = 'ALL'" class="filter-tab" :class="{ active: currentFilter === 'ALL' }">
                        الكل
                    </button>
                    <button
                        v-for="league in targetLeagues"
                        :key="league.id"
                        @click="currentFilter = league.id"
                        class="filter-tab"
                        :class="{ active: currentFilter === league.id }">
                        {{ league.label }}
                    </button>
                </div>
            </div>

            <div v-if="groupedMatches && Object.keys(groupedMatches).length > 0" class="matches-grid">
                <div v-for="(leagueMatches, leagueName) in groupedMatches" :key="leagueName" class="league-card">
                    <div class="league-header">
                        <span class="league-icon">🏆</span>
                        <span class="league-name">{{ leagueName }}</span>
                    </div>
                    <div class="matches-list">
                        <div v-for="match in leagueMatches" :key="match.id" class="match-item">

                            <div class="team-cell home">
                                <a :href="'/team/' + match.home_team" class="team-name">{{ match.home_team }}</a>
                                <img :src="match.home_logo || 'https://via.placeholder.com/40'" class="team-logo">
                            </div>

                            <div class="score-cell">
                                <template v-if="isFinished(match.status)">
                                    <span class="score-badge finished">
                                        {{ match.home_score }} - {{ match.away_score }}
                                    </span>
                                    <span class="match-status">انتهت</span>
                                </template>
                                <template v-else-if="['IN_PLAY', '1H', '2H', 'HT', 'PAUSED', 'ET', 'P'].includes(match.status)">
                                    <span class="score-badge live">
                                        {{ match.home_score }} - {{ match.away_score }}
                                    </span>
                                    <span class="live-indicator">مباشر {{ match.minute }}'</span>
                                </template>
                                <template v-else>
                                    <span class="score-badge upcoming">
                                        {{ formatTime(match.match_time) }}
                                    </span>
                                    <span class="match-status">لم تبدأ</span>
                                </template>
                            </div>

                            <div class="team-cell away">
                                <img :src="match.away_logo || 'https://via.placeholder.com/40'" class="team-logo">
                                <a :href="'/team/' + match.away_team" class="team-name">{{ match.away_team }}</a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="empty-state">
                <div class="empty-icon">⚽</div>
                <h3>لا توجد مباريات</h3>
                <p>لا توجد مباريات مسجلة لهذا التاريخ ({{ currentDate }}).</p>
                <button @click="selectDate(getLocalYMD(new Date()))" class="reset-btn">العودة لليوم</button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';

// 1️⃣ دالة التنسيق (تم التأكد من وضع الأصفار لحل المشكلة)
const getLocalYMD = (date) => {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0'); // يضمن 01، 02...
    const day = String(date.getDate()).padStart(2, '0');        // يضمن 01، 02...
    return `${year}-${month}-${day}`;
};

const matches = ref([]);
const loading = ref(true);
const currentFilter = ref('ALL');
const currentDate = ref(getLocalYMD(new Date())); // يبدأ بتاريخ اليوم

// 2️⃣ توليد شريط التواريخ (يومين قبل و 5 أيام بعد)
const dateList = computed(() => {
    const dates = [];
    // نولد قائمة من -2 (يومين فاتوا) إلى +5 (خمس أيام قدام)
    for (let i = -3; i <= 10; i++) {
        const d = new Date();
        d.setDate(d.getDate() + i);

        dates.push({
            fullDate: getLocalYMD(d),
            name: i === 0 ? 'اليوم' : i === 1 ? 'غداً' : d.toLocaleDateString('ar-EG', { weekday: 'short' }),
            number: d.getDate()
        });
    }
    return dates;
});

const targetLeagues = [
    { id: 'ENG', label: '🏴󠁧󠁢󠁥󠁮󠁧󠁿 الإنجليزي', keywords: ['Premier', 'England'] },
    { id: 'ESP', label: '🇪🇸 الإسباني', keywords: ['Liga', 'Spain', 'Primera'] }, // تم تعديل الكلمات لتكون أعم
    { id: 'ITA', label: '🇮🇹 الإيطالي', keywords: ['Serie A', 'Italy'] },
    { id: 'GER', label: '🇩🇪 الألماني', keywords: ['Bundesliga', 'Germany'] },
    { id: 'FRA', label: '🇫🇷 الفرنسي', keywords: ['Ligue 1', 'France'] },
    { id: 'UCL', label: '🇪🇺 الأبطال', keywords: ['Champions', 'UEFA'] },
    { id: 'KSA', label: '🇸🇦 السعودي', keywords: ['Saudi', 'Roshn', 'Professional'] },
    { id: 'EGY', label: '🇪🇬 المصري', keywords: ['Egypt', 'Premier'] }
];

const isFinished = (status) => ['FT', 'FINISHED', 'AET', 'PEN'].includes(status);

// 3️⃣ دالة اختيار التاريخ (مبسطة ومباشرة)
const selectDate = (dateString) => {
    currentDate.value = dateString;
    // إعادة تعيين الفلتر للكل عند تغيير اليوم لرؤية كل المباريات
    currentFilter.value = 'ALL';
    getMatches();
};

const formattedDateTitle = computed(() => {
    return new Date(currentDate.value).toLocaleDateString('ar-EG', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
});

// 4️⃣ التجميع والفلترة
const groupedMatches = computed(() => {
    if (!matches.value || !Array.isArray(matches.value)) return {};

    let filtered = matches.value;

    if (currentFilter.value === 'LIVE') {
        filtered = matches.value.filter(m =>
            ['IN_PLAY', '1H', '2H', 'HT', 'PAUSED', 'ET', 'P'].includes(m.status)
        );
    } else if (currentFilter.value !== 'ALL') {
        const selectedLeague = targetLeagues.find(l => l.id === currentFilter.value);
        if (selectedLeague) {
            filtered = matches.value.filter(m =>
                selectedLeague.keywords.some(k =>
                    (m.league_name && m.league_name.includes(k)) ||
                    (m.country && m.country.includes(k)) // بحث أوسع في اسم الدولة أيضاً
                )
            );
        }
    }

    return filtered.reduce((groups, match) => {
        const league = match.league_name || 'بطولات أخرى';
        if (!groups[league]) groups[league] = [];
        groups[league].push(match);
        return groups;
    }, {});
});

// 5️⃣ جلب البيانات
const getMatches = async () => {
    loading.value = true;
    matches.value = []; // تصفير المباريات القديمة أثناء التحميل

    console.log("Fetching matches for:", currentDate.value);

    try {
        const response = await fetch(`/api/matches?date=${currentDate.value}`);
        const data = await response.json();

        if (Array.isArray(data)) matches.value = data;
        else if (data.matches) matches.value = data.matches;
        else if (data.data) matches.value = data.data;
        else matches.value = [];

    } catch (error) {
        console.error('Error:', error);
        matches.value = [];
    } finally {
        loading.value = false;
    }
};

const formatTime = (dateString) => {
    return new Date(dateString).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });
};

onMounted(() => {
    getMatches();
    // تحديث تلقائي للمباريات المباشرة كل دقيقة
    setInterval(() => {
        const today = getLocalYMD(new Date());
        if(currentDate.value === today) getMatches();
    }, 60000);
});
</script>

<style scoped>
.matches-wrapper { max-width: 850px; margin: 0 auto; padding: 20px; font-family: 'Cairo', sans-serif; direction: rtl; }

/* --- ستايل شريط التواريخ الجديد --- */
.date-strip-container {
    background: white;
    padding: 10px;
    border-radius: 16px;
    margin-bottom: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    overflow: hidden;
}

.date-strip {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding-bottom: 5px;
    scrollbar-width: none; /* إخفاء السكرول بار */
    -ms-overflow-style: none;
}
.date-strip::-webkit-scrollbar { display: none; }

.date-card {
    background: #f8f9fa;
    border: 1px solid #eee;
    min-width: 70px;
    height: 70px;
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    transition: all 0.2s ease;
    flex-shrink: 0;
}

.date-card:hover { background: #f0f0f0; transform: translateY(-2px); }

.date-card.active {
    background: #27ae60;
    border-color: #27ae60;
    color: white;
    box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
    transform: scale(1.05);
}

.day-name { font-size: 12px; font-weight: bold; margin-bottom: 4px; }
.day-number { font-size: 18px; font-weight: 800; }

.current-date-display { text-align: center; font-size: 15px; color: #1a1a2e; margin-bottom: 20px; font-weight: 700; opacity: 0.8; background: #fcfcfc; padding: 8px; border-radius: 8px; border: 1px dashed #ddd; }

/* الفلاتر */
.filters-container { margin-bottom: 25px; position: sticky; top: 0; z-index: 10; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(5px); padding: 10px 0; border-bottom: 1px solid rgba(0,0,0,0.05); }
.filters-scroll { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 5px; scrollbar-width: none; }
.filters-scroll::-webkit-scrollbar { display: none; }

.filter-tab { background: #fff; border: 1px solid #e0e0e0; padding: 8px 18px; border-radius: 30px; font-weight: 700; font-size: 13px; color: #666; cursor: pointer; white-space: nowrap; transition: 0.3s; }
.filter-tab.active { background: #1a1a2e; color: white; border-color: #1a1a2e; }
.live-tab.active { background: #e74c3c; border-color: #e74c3c; }

/* باقي الستايلات كما هي لضمان عدم كسر التصميم */
.league-card { background: white; border-radius: 16px; margin-bottom: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.04); overflow: hidden; border: 1px solid rgba(0,0,0,0.02); }
.league-header { background: #fcfcfc; padding: 12px 20px; border-bottom: 1px solid #f0f0f0; display: flex; align-items: center; gap: 10px; }
.league-name { font-weight: 800; color: #1a1a2e; font-size: 15px; }
.match-item { display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; border-bottom: 1px solid #f7f7f7; }
.match-item:last-child { border-bottom: none; }
.team-cell { flex: 1; display: flex; align-items: center; gap: 10px; }
.home { justify-content: flex-end; text-align: left; }
.away { justify-content: flex-start; text-align: right; }
.team-name { font-weight: 700; color: #2d3436; font-size: 14px; text-decoration: none; }
.team-logo { width: 30px; height: 30px; object-fit: contain; }
.score-cell { flex: 0 0 100px; text-align: center; display: flex; flex-direction: column; align-items: center; }
.score-badge { font-size: 16px; font-weight: 800; padding: 4px 12px; border-radius: 8px; display: inline-block; color: #1a1a2e; background: #f3f4f6; }
.score-badge.live { color: #e74c3c; background: rgba(231, 76, 60, 0.1); }
.match-status, .live-indicator { font-size: 10px; margin-top: 4px; color: #999; font-weight: 600; }
.live-indicator { color: #e74c3c; }
.loading-state, .empty-state { text-align: center; padding: 40px 20px; color: #888; }
.spinner { width: 30px; height: 30px; border: 3px solid #eee; border-top-color: #27ae60; border-radius: 50%; margin: 0 auto 15px; animation: spin 0.8s linear infinite; }
.reset-btn { margin-top: 15px; padding: 8px 20px; background: #27ae60; color: white; border: none; border-radius: 20px; cursor: pointer; }

@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
</style>
