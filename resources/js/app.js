// resources/js/app.js

import './bootstrap';
import { createApp } from 'vue';

// تغيير أسماء المتغيرات هنا للتمييز
import MatchesListComponent from './components/MatchesList.vue';
import HomePageComponent from './components/HomePage.vue';
import NewsSectionComponent from './components/NewsSection.vue';
import AppHeaderComponent from './components/AppHeader.vue';
import AppFooterComponent from './components/AppFooter.vue';

const app = createApp({});

// تسجيل المكونات بالأسماء اللي هتستخدمها في الـ Blade
app.component('matches-list', MatchesListComponent);
app.component('home-page', HomePageComponent);
app.component('news-section', NewsSectionComponent);
app.component('app-header', AppHeaderComponent);
app.component('app-footer', AppFooterComponent);

app.mount('#app');
