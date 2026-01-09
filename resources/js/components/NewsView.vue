<template>
    <div class="news-wrapper">
        <div class="page-header">
            <h1>📰 آخر الأخبار الرياضية</h1>
            <p>تغطية شاملة لأهم الأحداث الكروية حول العالم</p>
        </div>

        <div class="categories-nav">
            <button
                v-for="cat in categories"
                :key="cat.slug"
                @click="currentCategory = cat.slug"
                class="cat-btn"
                :class="{ active: currentCategory === cat.slug }"
            >
                {{ cat.name }}
            </button>
        </div>

        <div v-if="loading" class="news-grid">
            <div v-for="n in 6" :key="n" class="skeleton-card">
                <div class="sk-img"></div>
                <div class="sk-text"></div>
                <div class="sk-text short"></div>
            </div>
        </div>

        <div v-else-if="filteredPosts.length > 0" class="news-grid">
            <article v-for="post in filteredPosts" :key="post.id" class="news-card">
                <div class="image-box">
                    <img :src="post.image || defaultImg" :alt="post.title" loading="lazy">
                    <span class="category-badge">{{ post.category }}</span>
                </div>
                <div class="content-box">
                    <span class="post-date">📅 {{ formatDate(post.created_at) }}</span>
                    <h2 class="post-title">
                        <a :href="'/news/' + post.slug">{{ post.title }}</a>
                    </h2>
                    <p class="post-excerpt">{{ post.excerpt }}</p>
                    <a :href="'/news/' + post.slug" class="read-more">إقرأ المزيد</a>
                </div>
            </article>
        </div>

        <div v-else class="empty-news">
            <div class="empty-icon">📂</div>
            <h3>لا توجد أخبار حالياً في هذا القسم</h3>
            <button @click="currentCategory = 'ALL'" class="reset-btn">عرض كل الأخبار</button>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';

const posts = ref([]);
const loading = ref(true);
const currentCategory = ref('ALL');
const defaultImg = 'https://via.placeholder.com/600x400?text=Kora+Plus';

const categories = [
    { name: 'الكل', slug: 'ALL' },
    { name: 'أخبار عالمية', slug: 'عالمية' },
    { name: 'انتقالات', slug: 'انتقالات' },
    { name: 'الدوريات الكبرى', slug: 'دوريات' },
    { name: 'فيديوهات', slug: 'فيديو' }
];

// فلترة الأخبار حسب القسم
const filteredPosts = computed(() => {
    if (currentCategory.value === 'ALL') return posts.value;
    return posts.value.filter(post => post.category === currentCategory.value);
});

const formatDate = (dateString) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString('ar-EG', {
        year: 'numeric', month: 'long', day: 'numeric'
    });
};

const getPosts = async () => {
    try {
        const response = await fetch('/api/posts');
        const data = await response.json();
        posts.value = data;
        loading.value = false;
    } catch (error) {
        console.error('Error fetching posts:', error);
        loading.value = false;
    }
};

onMounted(() => {
    getPosts();
});
</script>

<style scoped>
.news-wrapper { max-width: 1100px; margin: 0 auto; padding: 30px 20px; font-family: 'Cairo', sans-serif; direction: rtl; }

.page-header { text-align: center; margin-bottom: 40px; }
.page-header h1 { font-size: 2.2rem; font-weight: 800; color: #1a1a2e; margin-bottom: 10px; }
.page-header p { color: #666; font-size: 1.1rem; }

/* الفلاتر */
.categories-nav { display: flex; justify-content: center; gap: 10px; margin-bottom: 40px; flex-wrap: wrap; }
.cat-btn {
    background: #f8f9fa; border: 1px solid #eee; padding: 10px 25px; border-radius: 30px;
    cursor: pointer; font-weight: 700; color: #555; transition: 0.3s;
}
.cat-btn:hover { background: #eee; }
.cat-btn.active { background: #27ae60; color: white; border-color: #27ae60; box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3); }

/* شبكة الأخبار */
.news-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 30px; }

.news-card {
    background: white; border-radius: 20px; overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.4s; border: 1px solid #f0f0f0;
}
.news-card:hover { transform: translateY(-10px); box-shadow: 0 15px 40px rgba(0,0,0,0.1); }

.image-box { position: relative; height: 210px; overflow: hidden; }
.image-box img { width: 100%; height: 100%; object-fit: cover; transition: 0.6s; }
.news-card:hover .image-box img { transform: scale(1.1); }

.category-badge {
    position: absolute; top: 15px; right: 15px; background: #27ae60; color: white;
    padding: 5px 15px; border-radius: 8px; font-size: 0.8rem; font-weight: bold;
}

.content-box { padding: 20px; }
.post-date { font-size: 0.8rem; color: #999; margin-bottom: 10px; display: block; }
.post-title { font-size: 1.25rem; font-weight: 800; line-height: 1.5; margin-bottom: 15px; }
.post-title a { text-decoration: none; color: #1a1a2e; }
.post-title a:hover { color: #27ae60; }
.post-excerpt { color: #666; font-size: 0.95rem; line-height: 1.6; margin-bottom: 20px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }

.read-more { color: #27ae60; font-weight: 700; text-decoration: none; font-size: 0.9rem; border-bottom: 2px solid transparent; transition: 0.3s; }
.read-more:hover { border-bottom-color: #27ae60; }

/* Skeleton */
.skeleton-card { background: #f9f9f9; height: 400px; border-radius: 20px; padding: 15px; }
.sk-img { height: 200px; background: #eee; border-radius: 15px; margin-bottom: 20px; position: relative; overflow: hidden; }
.sk-text { height: 15px; background: #eee; border-radius: 5px; width: 90%; margin-bottom: 10px; position: relative; overflow: hidden; }
.sk-text.short { width: 50%; }

/* تأثير اللمعان للتحميل */
.sk-img::after, .sk-text::after {
    content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.6), transparent);
    animation: shimmer 1.5s infinite;
}

@keyframes shimmer { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }

.empty-news { text-align: center; padding: 60px; color: #888; }
.empty-icon { font-size: 50px; margin-bottom: 20px; opacity: 0.5; }
.reset-btn { margin-top: 20px; padding: 10px 25px; background: #1a1a2e; color: white; border: none; border-radius: 25px; cursor: pointer; }

@media (max-width: 600px) {
    .news-grid { grid-template-columns: 1fr; }
    .page-header h1 { font-size: 1.8rem; }
}
</style>
