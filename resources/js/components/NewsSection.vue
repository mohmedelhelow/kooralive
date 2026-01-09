<template>
    <div class="news-page-wrapper">

        <div class="page-header">
            <h1>📰 مركز الأخبار</h1>
            <p>تغطية حصرية لأحدث أخبار الكرة العالمية والمحلية</p>
        </div>

        <div v-if="loading" class="loading-state">
            <div class="spinner"></div>
            <p>جاري تحميل الأخبار...</p>
        </div>

        <div v-else-if="filteredPosts.length > 0" class="news-grid">
            <div v-for="post in filteredPosts" :key="post.id" class="news-card">

                <div class="card-img-wrapper">
                    <img :src="post.image || 'https://via.placeholder.com/600x400?text=Kora+Live'" alt="News Image">
                    <span class="category-badge">{{ post.category }}</span>
                </div>

                <div class="card-body">
                    <div class="card-meta">
                        <span class="date">📅 {{ formatDate(post.created_at) }}</span>
                    </div>

                    <h3 class="card-title">
                        <a :href="'/news/' + post.slug">{{ post.title }}</a>
                    </h3>

                    <p class="card-excerpt" v-if="post.excerpt">{{ post.excerpt }}</p>

                    <a :href="'/news/' + post.slug" class="read-more-link">
                        قراءة المزيد <i class="arrow-icon">←</i>
                    </a>
                </div>
            </div>
        </div>

        <div v-else class="empty-state">
            <div class="empty-icon">📭</div>
            <h3>لا توجد أخبار في هذا القسم</h3>
            <button @click="currentCategory = 'ALL'" class="reset-btn">عرض كل الأخبار</button>
        </div>

    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';

const posts = ref([]);
const loading = ref(true);
const currentCategory = ref('ALL');

const getPosts = async () => {
    loading.value = true;
    try {
        const response = await fetch('/api/posts');
        if (response.ok) {
            const data = await response.json();
            posts.value = Array.isArray(data) ? data : (data.data || []);
        }
    } catch (error) {
        console.error('فشل في جلب الأخبار:', error);
    } finally {
        loading.value = false;
    }
};

const filteredPosts = computed(() => {
    if (!posts.value || !Array.isArray(posts.value)) return [];
    if (currentCategory.value === 'ALL') return posts.value;
    return posts.value.filter(post => post.category === currentCategory.value);
});

// دالة لتنسيق التاريخ ليظهر بشكل جميل
const formatDate = (dateString) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString('ar-EG', {
        year: 'numeric', month: 'long', day: 'numeric'
    });
};

onMounted(() => {
    getPosts();
});
</script>

<style scoped>
.news-page-wrapper {
    max-width: 1100px;
    margin: 0 auto;
    padding: 30px 20px;
    font-family: 'Cairo', sans-serif;
    direction: rtl;
    color: #2d3436;
}

/* === رأس الصفحة === */
.page-header {
    text-align: center;
    margin-bottom: 30px;
}
.page-header h1 {
    font-size: 2rem;
    font-weight: 800;
    color: #1a1a2e;
    margin-bottom: 5px;
}
.page-header p {
    color: #777;
    font-size: 1rem;
}

/* === شريط الفلترة === */
.filter-container {
    margin-bottom: 30px;
    display: flex;
    justify-content: center;
}
.filter-scroll {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: center;
}
.filter-btn {
    background: #f1f2f6;
    border: none;
    padding: 10px 25px;
    border-radius: 30px;
    font-family: 'Cairo', sans-serif;
    font-weight: 700;
    color: #636e72;
    cursor: pointer;
    transition: all 0.3s ease;
}
.filter-btn:hover {
    background: #dfe6e9;
    transform: translateY(-2px);
}
.filter-btn.active {
    background: #27ae60;
    color: white;
    box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
}

/* === شبكة الأخبار === */
.news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 25px;
}

/* === كارت الخبر === */
.news-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    border: 1px solid #f1f2f6;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.news-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}

/* صورة الخبر وتأثير الزوم */
.card-img-wrapper {
    position: relative;
    height: 200px;
    overflow: hidden;
}
.card-img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.news-card:hover .card-img-wrapper img {
    transform: scale(1.1);
}

/* بادج القسم فوق الصورة */
.category-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(39, 174, 96, 0.9);
    color: white;
    padding: 4px 12px;
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: bold;
    backdrop-filter: blur(4px);
}

/* محتوى الكارت */
.card-body {
    padding: 20px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.card-meta {
    margin-bottom: 10px;
}
.date {
    font-size: 0.8rem;
    color: #999;
    display: flex;
    align-items: center;
    gap: 5px;
}

.card-title {
    font-size: 1.1rem;
    font-weight: 800;
    line-height: 1.5;
    margin-bottom: 10px;
    display: -webkit-box;
    -webkit-line-clamp: 2; /* يظهر سطرين بس */
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.card-title a {
    text-decoration: none;
    color: #2d3436;
    transition: 0.2s;
}
.card-title a:hover {
    color: #27ae60;
}

.card-excerpt {
    font-size: 0.9rem;
    color: #636e72;
    margin-bottom: 20px;
    line-height: 1.6;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.read-more-link {
    margin-top: auto;
    color: #27ae60;
    text-decoration: none;
    font-weight: 700;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: 0.2s;
}
.read-more-link:hover {
    gap: 10px; /* حركة السهم */
}

/* === حالات التحميل والفراغ === */
.loading-state, .empty-state {
    text-align: center;
    padding: 50px;
    color: #888;
}

.spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid #27ae60;
    border-radius: 50%;
    margin: 0 auto 15px;
    animation: spin 1s linear infinite;
}

.empty-icon {
    font-size: 4rem;
    margin-bottom: 10px;
    opacity: 0.5;
}

.reset-btn {
    background: #1a1a2e;
    color: white;
    border: none;
    padding: 10px 25px;
    border-radius: 20px;
    cursor: pointer;
    font-weight: bold;
    margin-top: 15px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* للموبايل */
@media (max-width: 600px) {
    .news-grid {
        grid-template-columns: 1fr; /* عمود واحد في الموبايل */
    }
    .filter-btn {
        padding: 8px 15px;
        font-size: 0.85rem;
    }
}
</style>
