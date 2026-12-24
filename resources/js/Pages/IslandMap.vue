<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import { useForm, router } from '@inertiajs/vue3';

const props = defineProps({
    parent: { type: Object, default: null },
    children: { type: Array, default: () => [] },
    selectedChildId: { type: Number, default: null },
    topicProgress: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({}) },
    recentAttempts: { type: Array, default: () => [] },
    subjects: { type: Object, default: () => ({}) },
    manualQuestionCounts: { type: Object, default: () => ({}) },
    weeklyStats: { type: Object, default: () => ({}) },
    reviewTopics: { type: Array, default: () => [] },
    learningRecommendation: { type: Object, default: null },
    isQuranReviewer: { type: Boolean, default: false },
    quranSources: { type: Array, default: () => [] },
    lastResult: { type: Object, default: null },
    activeChallenge: { type: Object, default: null },
});

const view = ref(props.activeChallenge ? 'challenge' : props.parent ? 'learning' : 'account');
const authMode = ref('register');
const subjectSlug = ref(props.activeChallenge?.subject ?? 'matematika');
const selectedTopic = ref(props.activeChallenge?.topic ?? 'penjumlahan');
const selectedGrade = ref(null);
const activeQuestionIndex = ref(0);
const pickedAnswer = ref(null);
const answerChecked = ref(false);
const answers = ref({});
const showChildForm = ref(false);
const showQuestionForm = ref(false);
const showAudioSettings = ref(false);
const showResult = ref(false);
const correctOptionIndex = ref(0);
const soundOn = ref(typeof window === 'undefined' || window.localStorage.getItem('pulau-angka-sound') !== 'off');
const musicOn = ref(typeof window === 'undefined' || window.localStorage.getItem('pulau-angka-music') !== 'off');
const soundThemes = {
    playful: {
        label: 'Ceria',
        effects: {
            tap: [[720, 0, 0.08, 0.028, 'triangle'], [960, 0.04, 0.06, 0.014, 'sine']],
            menu: [[587, 0, 0.11, 0.025, 'sine'], [784, 0.07, 0.12, 0.021, 'sine'], [1047, 0.15, 0.18, 0.018, 'triangle']],
            correct: [[659, 0, 0.12, 0.04, 'sine'], [880, 0.1, 0.13, 0.035, 'sine'], [1175, 0.2, 0.2, 0.03, 'triangle']],
            incorrect: [[392, 0, 0.11, 0.025, 'triangle'], [330, 0.1, 0.15, 0.02, 'sine']],
            complete: [[523, 0, 0.14, 0.035, 'sine'], [659, 0.11, 0.14, 0.035, 'sine'], [784, 0.22, 0.16, 0.03, 'sine'], [1047, 0.34, 0.25, 0.03, 'triangle']],
        },
        music: {
            melody: [261.63, 329.63, 392, 329.63, 293.66, 349.23, 440, 349.23, 261.63, 329.63, 392, 493.88, 440, 392, 329.63, 293.66],
            bassNotes: [130.81, 174.61, 196, 146.83],
            beatMs: 720,
            leadWave: 'sine',
            bassWave: 'sine',
        },
    },
    gentle: {
        label: 'Lembut',
        effects: {
            tap: [[523, 0, 0.12, 0.02, 'sine']],
            menu: [[523, 0, 0.18, 0.022, 'sine'], [659, 0.16, 0.2, 0.02, 'sine'], [784, 0.34, 0.25, 0.018, 'sine']],
            correct: [[523, 0, 0.2, 0.03, 'sine'], [659, 0.17, 0.22, 0.026, 'sine'], [784, 0.34, 0.26, 0.022, 'sine']],
            incorrect: [[349, 0, 0.2, 0.02, 'sine'], [294, 0.17, 0.22, 0.016, 'sine']],
            complete: [[392, 0, 0.2, 0.024, 'sine'], [523, 0.18, 0.22, 0.024, 'sine'], [659, 0.38, 0.25, 0.022, 'sine'], [784, 0.62, 0.35, 0.02, 'sine']],
        },
        music: {
            melody: [261.63, 293.66, 349.23, 392, 349.23, 293.66, 261.63, 329.63, 392, 440, 392, 349.23, 293.66, 329.63, 261.63, 293.66],
            bassNotes: [130.81, 146.83, 174.61, 130.81],
            beatMs: 880,
            leadWave: 'sine',
            bassWave: 'sine',
        },
    },
    retro: {
        label: 'Retro game',
        effects: {
            tap: [[660, 0, 0.055, 0.018, 'square']],
            menu: [[440, 0, 0.08, 0.022, 'square'], [660, 0.08, 0.08, 0.02, 'square'], [880, 0.16, 0.12, 0.018, 'square']],
            correct: [[784, 0, 0.08, 0.026, 'square'], [988, 0.09, 0.1, 0.024, 'square'], [1175, 0.2, 0.14, 0.02, 'square']],
            incorrect: [[330, 0, 0.09, 0.02, 'square'], [247, 0.1, 0.13, 0.018, 'square']],
            complete: [[523, 0, 0.1, 0.022, 'square'], [659, 0.1, 0.1, 0.022, 'square'], [784, 0.2, 0.1, 0.02, 'square'], [1047, 0.3, 0.2, 0.02, 'square']],
        },
        music: {
            melody: [392, 523.25, 659.25, 523.25, 440, 587.33, 698.46, 587.33, 392, 523.25, 659.25, 783.99, 698.46, 659.25, 523.25, 440],
            bassNotes: [130.81, 164.81, 196, 146.83],
            beatMs: 590,
            leadWave: 'triangle',
            bassWave: 'square',
        },
    },
};
const soundThemeOptions = Object.entries(soundThemes).map(([id, theme]) => ({ id, label: theme.label }));
const savedSoundTheme = typeof window === 'undefined' ? 'playful' : window.localStorage.getItem('pulau-angka-sound-theme');
const soundTheme = ref(Object.prototype.hasOwnProperty.call(soundThemes, savedSoundTheme) ? savedSoundTheme : 'playful');
let audioContext = null;
let musicBus = null;
let musicTimer = null;
let musicStep = 0;
let challengeClockTimer = null;
const challengeNow = ref(Date.now());
const avatarOptions = ['🐢', '🐬', '🦊', '🐼', '🐸', '🦄'];
const hijaiyahLetters = [
    { letter: 'ا', name: 'Alif' }, { letter: 'ب', name: 'Ba' }, { letter: 'ت', name: 'Ta' }, { letter: 'ث', name: 'Tsa' },
    { letter: 'ج', name: 'Jim' }, { letter: 'ح', name: 'Ha' }, { letter: 'خ', name: 'Kha' }, { letter: 'د', name: 'Dal' },
    { letter: 'ذ', name: 'Dzal' }, { letter: 'ر', name: 'Ra' }, { letter: 'ز', name: 'Zai' }, { letter: 'س', name: 'Sin' },
    { letter: 'ش', name: 'Syin' }, { letter: 'ص', name: 'Shad' }, { letter: 'ض', name: 'Dhad' }, { letter: 'ط', name: 'Tha' },
    { letter: 'ظ', name: 'Zha' }, { letter: 'ع', name: 'Ain' }, { letter: 'غ', name: 'Ghain' }, { letter: 'ف', name: 'Fa' },
    { letter: 'ق', name: 'Qaf' }, { letter: 'ك', name: 'Kaf' }, { letter: 'ل', name: 'Lam' }, { letter: 'م', name: 'Mim' },
    { letter: 'ن', name: 'Nun' }, { letter: 'و', name: 'Wau' }, { letter: 'ه', name: 'Ha' }, { letter: 'ي', name: 'Ya' },
];
const quranStages = [
    {
        id: 1,
        title: 'Kenal huruf hijaiyah',
        summary: 'Lihat bentuk huruf dan kenali namanya.',
        lesson: 'Ketuk huruf untuk melihat nama bacaannya. Minta orang tua atau guru membantu melafalkan nama huruf.',
        questions: [
            { prompt: 'Nama huruf ini apa?', display: 'ب', options: ['Ba', 'Ta', 'Tsa', 'Nun'], answer: 'Ba' },
            { prompt: 'Nama huruf ini apa?', display: 'ث', options: ['Ta', 'Jim', 'Tsa', 'Sin'], answer: 'Tsa' },
            { prompt: 'Nama huruf ini apa?', display: 'ج', options: ['Ha', 'Jim', 'Kha', 'Dal'], answer: 'Jim' },
            { prompt: 'Nama huruf ini apa?', display: 'ر', options: ['Zai', 'Dal', 'Ra', 'Wau'], answer: 'Ra' },
            { prompt: 'Nama huruf ini apa?', display: 'ن', options: ['Nun', 'Ba', 'Mim', 'Ya'], answer: 'Nun' },
        ],
    },
    {
        id: 2,
        title: 'Harakat pendek',
        summary: 'Bedakan bunyi a, i, dan u.',
        lesson: 'Fathah memberi bunyi pendek a, kasrah memberi bunyi pendek i, dan dammah memberi bunyi pendek u. Contoh berikut memakai huruf Ba.',
        examples: [
            { text: 'بَ', label: 'Ba · fathah' },
            { text: 'بِ', label: 'Bi · kasrah' },
            { text: 'بُ', label: 'Bu · dammah' },
        ],
        questions: [
            { prompt: 'Harakat apa yang ada pada contoh ini?', display: 'بَ', options: ['Fathah', 'Kasrah', 'Dammah', 'Sukun'], answer: 'Fathah' },
            { prompt: 'Harakat apa yang ada pada contoh ini?', display: 'بِ', options: ['Dammah', 'Fathah', 'Kasrah', 'Sukun'], answer: 'Kasrah' },
            { prompt: 'Harakat apa yang ada pada contoh ini?', display: 'بُ', options: ['Kasrah', 'Sukun', 'Fathah', 'Dammah'], answer: 'Dammah' },
            { prompt: 'Fathah menghasilkan bunyi vokal pendek...', display: 'بَ', options: ['a', 'i', 'u', 'tanpa vokal'], answer: 'a' },
            { prompt: 'Dammah menghasilkan bunyi vokal pendek...', display: 'بُ', options: ['i', 'u', 'a', 'tanpa vokal'], answer: 'u' },
        ],
    },
    {
        id: 3,
        title: 'Rangkai bunyi',
        summary: 'Baca dua suku bunyi dari kanan ke kiri.',
        lesson: 'Latihan ini menggabungkan huruf dan harakat yang sudah dikenal. Contoh-contohnya adalah rangkaian bunyi latihan, bukan kata atau ayat Al-Qur’an.',
        examples: [
            { text: 'بَتَ', label: 'ba-ta' },
            { text: 'تَبَ', label: 'ta-ba' },
            { text: 'بِتَ', label: 'bi-ta' },
            { text: 'تُبَ', label: 'tu-ba' },
        ],
        questions: [
            { prompt: 'Baca rangkaian dari kanan ke kiri.', display: 'بَتَ', options: ['ba-ta', 'ta-ba', 'bi-ta', 'bu-ta'], answer: 'ba-ta' },
            { prompt: 'Baca rangkaian dari kanan ke kiri.', display: 'تَبَ', options: ['ba-ta', 'ta-ba', 'ta-bi', 'tu-ba'], answer: 'ta-ba' },
            { prompt: 'Baca rangkaian dari kanan ke kiri.', display: 'بِتَ', options: ['ba-ta', 'bi-ta', 'ta-bi', 'bu-ta'], answer: 'bi-ta' },
            { prompt: 'Baca rangkaian dari kanan ke kiri.', display: 'تُبَ', options: ['tu-ba', 'ta-ba', 'bu-ta', 'ti-ba'], answer: 'tu-ba' },
            { prompt: 'Baca rangkaian dari kanan ke kiri.', display: 'بَتُ', options: ['ba-tu', 'tu-ba', 'bi-ta', 'ta-bu'], answer: 'ba-tu' },
        ],
    },
    {
        id: 4,
        title: 'Sukun, tanwin, dan mad',
        summary: 'Kenali tanda dasar dan contoh vokal panjang.',
        lesson: 'Sukun menandai huruf tanpa vokal pendek setelahnya. Tanwin berbunyi an, in, atau un. Pada latihan dasar, fathah bertemu alif, kasrah bertemu ya, dan dammah bertemu wau untuk bunyi panjang.',
        examples: [
            { text: 'بْ', label: 'Ba dengan sukun' },
            { text: 'بً · بٍ · بٌ', label: 'Fathatan · kasratan · dammatan' },
            { text: 'بَا · بِي · بُو', label: 'Baa · bii · buu' },
        ],
        questions: [
            { prompt: 'Apa tanda sukun pada huruf?', display: 'بْ', options: ['Tanpa vokal pendek setelahnya', 'Bunyi panjang', 'Bunyi an', 'Huruf dibaca dua kali'], answer: 'Tanpa vokal pendek setelahnya' },
            { prompt: 'Bunyi panjang yang dicontohkan di sini adalah...', display: 'بَا', options: ['baa', 'bi', 'bu', 'ba-ta'], answer: 'baa' },
            { prompt: 'Bunyi panjang yang dicontohkan di sini adalah...', display: 'بِي', options: ['baa', 'bii', 'buu', 'ba'], answer: 'bii' },
            { prompt: 'Bunyi tanwin pada tanda ini adalah...', display: 'بً', options: ['an', 'in', 'un', 'aa'], answer: 'an' },
            { prompt: 'Bunyi tanwin pada tanda ini adalah...', display: 'بٌ', options: ['in', 'aa', 'un', 'an'], answer: 'un' },
        ],
    },
];

const registerForm = useForm({ name: '', email: '', password: '', password_confirmation: '' });
const loginForm = useForm({ email: '', password: '', remember: true });
const childForm = useForm({ nickname: '', avatar: '🐢', pin: '', grade: 2 });
const questionForm = useForm({
    subject: 'matematika',
    topic: 'penjumlahan',
    level: 1,
    prompt: '',
    options: ['', '', '', ''],
    answer: '',
});
const quranSourceForm = useForm({
    text_source: '',
    text_source_url: '',
    audio_source: '',
    audio_license: '',
});
const quranReviewForm = useForm({ decision: '', review_note: '' });
const quranReviewNotes = ref({});
const quranCatalogLoading = ref(false);
const quranCatalogError = ref('');
const quranTranslations = ref([]);
const quranReciters = ref([]);
const selectedQuranTranslation = ref('');
const selectedQuranReciter = ref('');
const selectedQuranStage = ref(1);
const completedQuranStages = ref([]);
const selectedHijaiyah = ref(hijaiyahLetters[0]);
const quranQuizState = ref('intro');
const quranQuizIndex = ref(0);
const quranQuizCorrect = ref(0);
const quranQuizAnswer = ref(null);
const challengeForm = useForm({ answers: {}, challenge_token: '' });

const activeChild = computed(() => props.children.find((child) => child.id === props.selectedChildId) ?? null);
const quranStage = computed(() => quranStages.find((stage) => stage.id === selectedQuranStage.value) ?? quranStages[0]);
const currentQuranQuestion = computed(() => quranStage.value.questions?.[quranQuizIndex.value] ?? null);
const quranStageCards = computed(() => [
    ...quranStages.map((stage) => ({
        ...stage,
        completed: completedQuranStages.value.includes(stage.id),
        unlocked: stage.id === 1 || completedQuranStages.value.includes(stage.id - 1),
    })),
    {
        id: 5,
        title: 'Kata dan ayat',
        summary: 'Menunggu tinjauan sumber dan isi oleh peninjau.',
        completed: false,
        unlocked: false,
    },
]);
const quranSourceStatus = computed(() => {
    const latestSubmission = props.quranSources[0];
    if (!latestSubmission) return 'Belum diajukan';
    if (latestSubmission.status === 'approved') return 'Metadata ditinjau';
    if (latestSubmission.status === 'pending') return 'Menunggu tinjauan';

    return 'Perlu diperbarui';
});
const activeSubject = computed(() => props.subjects[subjectSlug.value] ?? null);
const availableTopics = computed(() => Object.entries(props.subjects).flatMap(([subject, data]) =>
    Object.entries(data.topics).map(([slug, topic]) => ({
        ...topic,
        subject,
        subjectName: data.name,
        subjectEmoji: data.emoji,
        color: data.color,
        soft: data.soft,
        slug,
        progress: props.topicProgress.find((entry) => entry.subject === subject && entry.topic === slug),
    })),
));
const studyTopics = computed(() => availableTopics.value.filter((topic) =>
    topic.subject === subjectSlug.value && (!selectedGrade.value || topic.grades?.includes(selectedGrade.value)),
));
const activeLesson = computed(() => availableTopics.value.find((item) =>
    item.subject === subjectSlug.value && item.slug === selectedTopic.value,
) ?? null);
const topics = computed(() => Object.entries(activeSubject.value?.topics ?? {}).map(([slug, topic]) => ({
    ...topic,
    slug,
    progress: props.topicProgress.find((entry) => entry.subject === subjectSlug.value && entry.topic === slug),
})));
const selectedRegion = computed(() => topics.value.find((region) => region.slug === selectedTopic.value) ?? topics.value[0] ?? null);
const islandLevels = computed(() => selectedRegion.value?.progress?.levels ?? []);
const totalIslandCount = computed(() => topics.value.reduce((sum, region) => sum + region.island_count, 0));
const nextIsland = computed(() => {
    for (const region of topics.value) {
        const level = region.progress?.levels?.find((item) => item.unlocked && !item.completed);
        if (level) return { region, level };
    }

    return null;
});
const topic = computed(() => activeSubject.value?.topics?.[selectedTopic.value] ?? null);
const questions = computed(() => props.activeChallenge?.questions ?? []);
const question = computed(() => questions.value[activeQuestionIndex.value] ?? null);
const isCorrect = computed(() => question.value && pickedAnswer.value === question.value.answer);
const childName = computed(() => activeChild.value?.name ?? 'Petualang');
const playerXp = computed(() => Math.max(0, Number(props.stats.stars) || 0) * 10);
const playerLevel = computed(() => Math.floor(playerXp.value / 100) + 1);
const levelXpProgress = computed(() => playerXp.value % 100);
const challengeElapsedSeconds = computed(() => {
    const startedAt = Number(props.activeChallenge?.startedAt);

    return startedAt ? Math.max(0, Math.floor(challengeNow.value / 1000) - startedAt) : 0;
});
const challengeElapsedLabel = computed(() => {
    const elapsed = challengeElapsedSeconds.value;
    const hours = Math.floor(elapsed / 3600);
    const minutes = Math.floor((elapsed % 3600) / 60);
    const seconds = elapsed % 60;
    const pad = (part) => String(part).padStart(2, '0');

    return hours ? `${pad(hours)}:${pad(minutes)}:${pad(seconds)}` : `${pad(Math.floor(elapsed / 60))}:${pad(seconds)}`;
});

function formatDuration(seconds) {
    const elapsed = Math.max(0, Math.floor(Number(seconds) || 0));
    const hours = Math.floor(elapsed / 3600);
    const minutes = Math.floor((elapsed % 3600) / 60);
    const remainingSeconds = elapsed % 60;

    if (hours) return `${hours} jam ${minutes} menit ${remainingSeconds} detik`;
    if (minutes) return `${minutes} menit ${remainingSeconds} detik`;

    return `${remainingSeconds} detik`;
}

function getAudioContext() {
    if (typeof window === 'undefined') return null;

    const AudioContextConstructor = window.AudioContext || window.webkitAudioContext;
    if (!AudioContextConstructor) return null;

    audioContext ??= new AudioContextConstructor();
    if (!musicBus) {
        musicBus = audioContext.createGain();
        musicBus.gain.value = 0.09;
        musicBus.connect(audioContext.destination);
    }

    return audioContext;
}

function resumeAudioContext(context) {
    if (context.state === 'suspended') {
        void context.resume().catch((error) => {
            console.error('Audio playback could not start.', error);
        });
    }
}

function playSound(kind, preview = false) {
    if (!soundOn.value && !preview) return;
    const context = getAudioContext();
    if (!context) return;
    resumeAudioContext(context);

    for (const [frequency, offset, duration, volume, waveform] of soundThemes[soundTheme.value].effects[kind] ?? []) {
        const startAt = context.currentTime + offset;
        const oscillator = context.createOscillator();
        const gain = context.createGain();

        oscillator.type = waveform;
        oscillator.frequency.setValueAtTime(frequency, startAt);
        gain.gain.setValueAtTime(0.0001, startAt);
        gain.gain.exponentialRampToValueAtTime(volume, startAt + 0.012);
        gain.gain.exponentialRampToValueAtTime(0.0001, startAt + duration);
        oscillator.connect(gain);
        gain.connect(context.destination);
        oscillator.start(startAt);
        oscillator.stop(startAt + duration + 0.02);
    }
}

function playMusicNote(frequency, duration, volume, waveform = 'triangle') {
    const context = getAudioContext();
    if (!context || !musicBus) return;

    const startAt = context.currentTime;
    const oscillator = context.createOscillator();
    const filter = context.createBiquadFilter();
    const envelope = context.createGain();

    oscillator.type = waveform;
    oscillator.frequency.setValueAtTime(frequency, startAt);
    filter.type = 'lowpass';
    filter.frequency.setValueAtTime(1450, startAt);
    envelope.gain.setValueAtTime(0.0001, startAt);
    envelope.gain.exponentialRampToValueAtTime(volume, startAt + 0.025);
    envelope.gain.exponentialRampToValueAtTime(0.0001, startAt + duration);
    oscillator.connect(filter);
    filter.connect(envelope);
    envelope.connect(musicBus);
    oscillator.start(startAt);
    oscillator.stop(startAt + duration + 0.04);
}

function stopMusic() {
    if (musicTimer) {
        window.clearInterval(musicTimer);
        musicTimer = null;
    }

    if (audioContext && musicBus) {
        musicBus.gain.setTargetAtTime(0.0001, audioContext.currentTime, 0.3);
    }
}

function startMusic() {
    if (!musicOn.value || musicTimer) return;
    const context = getAudioContext();
    if (!context || !musicBus || context.state !== 'running') return;

    const music = soundThemes[soundTheme.value].music;
    musicBus.gain.setTargetAtTime(0.09, context.currentTime, 0.4);
    musicStep = 0;
    const playNextBeat = () => {
        if (!musicOn.value) {
            stopMusic();
            return;
        }

        const beatSeconds = music.beatMs / 1000;
        playMusicNote(music.melody[musicStep % music.melody.length], beatSeconds * 0.67, 0.2, music.leadWave);
        if (musicStep % 4 === 0) {
            playMusicNote(music.bassNotes[Math.floor(musicStep / 4) % music.bassNotes.length], beatSeconds * 2.5, 0.11, music.bassWave);
        }
        musicStep++;
    };

    playNextBeat();
    musicTimer = window.setInterval(playNextBeat, music.beatMs);
}

function resumeMusicOnInteraction() {
    if (!musicOn.value) return;
    const context = getAudioContext();
    if (!context) return;

    if (context.state === 'running') {
        startMusic();
        return;
    }

    void context.resume().then(() => {
        if (musicOn.value) startMusic();
    }).catch((error) => {
        console.error('Background music could not start.', error);
    });
}

function toggleSound() {
    soundOn.value = !soundOn.value;
    window.localStorage.setItem('pulau-angka-sound', soundOn.value ? 'on' : 'off');
    if (soundOn.value) playSound('tap');
}

function toggleMusic() {
    musicOn.value = !musicOn.value;
    window.localStorage.setItem('pulau-angka-music', musicOn.value ? 'on' : 'off');

    if (musicOn.value) {
        resumeMusicOnInteraction();
    } else {
        stopMusic();
    }
}

function saveSoundTheme() {
    window.localStorage.setItem('pulau-angka-sound-theme', soundTheme.value);
    if (musicTimer) stopMusic();
    playSound('menu');
    if (musicOn.value) resumeMusicOnInteraction();
}

watch(() => props.activeChallenge?.startedAt, (startedAt) => {
    if (challengeClockTimer && typeof window !== 'undefined') {
        window.clearInterval(challengeClockTimer);
        challengeClockTimer = null;
    }

    if (!startedAt || typeof window === 'undefined') return;

    challengeNow.value = Date.now();
    challengeClockTimer = window.setInterval(() => {
        challengeNow.value = Date.now();
    }, 1000);
}, { immediate: true });

onBeforeUnmount(() => {
    stopMusic();
    if (challengeClockTimer && typeof window !== 'undefined') window.clearInterval(challengeClockTimer);
    if (audioContext) {
        void audioContext.close();
    }
});

watch(() => props.parent, (parent) => {
    if (parent) {
        if (view.value === 'account') view.value = 'learning';
        if (!props.children.length) showChildForm.value = true;
    }
}, { immediate: true });

watch(() => props.lastResult, (result) => {
    if (result) showResult.value = true;
});

watch(activeChild, (child) => {
    if (!child) {
        selectedGrade.value = null;
        completedQuranStages.value = [];
        selectedQuranStage.value = 1;
        return;
    }

    const savedGrade = typeof window === 'undefined' ? child.grade : Number(window.localStorage.getItem(`pulau-angka-grade-${child.id}`));
    selectedGrade.value = savedGrade >= 1 && savedGrade <= 6 ? savedGrade : child.grade;

    const savedStages = typeof window === 'undefined'
        ? ''
        : window.localStorage.getItem(`pulau-angka-quran-course-${child.id}`) ?? '';
    completedQuranStages.value = savedStages
        .split(',')
        .map(Number)
        .filter((stage) => quranStages.some((item) => item.id === stage));
    selectedQuranStage.value = quranStages.find((stage) => !completedQuranStages.value.includes(stage.id))?.id ?? 4;
    quranQuizState.value = 'intro';
}, { immediate: true });

watch(() => props.activeChallenge, (challenge) => {
    if (!challenge) {
        if (view.value === 'challenge') view.value = 'map';
        return;
    }

    subjectSlug.value = challenge.subject;
    selectedTopic.value = challenge.topic;
    activeQuestionIndex.value = 0;
    pickedAnswer.value = null;
    answerChecked.value = false;
    answers.value = {};
    view.value = 'challenge';
    startMusic();
}, { immediate: true });

function registerParent() {
    registerForm.post('/register', {
        onSuccess: () => {
            view.value = 'learning';
            showChildForm.value = true;
            playSound('complete');
        },
    });
}

function loginParent() {
    loginForm.post('/login', {
        onSuccess: () => { view.value = 'learning'; },
    });
}

function createChild() {
    childForm.post('/children', {
        onSuccess: () => {
            showChildForm.value = false;
            childForm.reset();
            view.value = 'learning';
            playSound('complete');
        },
    });
}

function selectChild(child) {
    router.post('/children/select', { child_id: child.id }, { preserveScroll: true });
}

function logout() {
    router.post('/logout');
}

function goLearning() {
    view.value = 'learning';
    playSound('menu');
}

function goQuranLearning() {
    view.value = 'quran-learning';
    playSound('menu');
}

function chooseGrade(grade) {
    selectedGrade.value = grade;
    if (activeChild.value) {
        window.localStorage.setItem(`pulau-angka-grade-${activeChild.value.id}`, String(grade));
    }
    playSound('tap');
}

function openTopicMap(item) {
    subjectSlug.value = item.subject;
    selectedTopic.value = item.slug;
    view.value = 'map';
    playSound('tap');
}

function openLesson(item) {
    subjectSlug.value = item.subject;
    selectedTopic.value = item.slug;
    view.value = 'lesson';
    playSound('tap');
}

function openDashboardTopic(item) {
    openLesson({ subject: item.subject, slug: item.topic });
}

function openQuranLearning() {
    view.value = 'quran-learning';
    playSound('menu');
}

function selectQuranStage(stage) {
    if (!stage.unlocked) return;

    selectedQuranStage.value = stage.id;
    quranQuizState.value = 'intro';
    selectedHijaiyah.value = hijaiyahLetters[0];
    playSound('tap');
}

function startQuranQuiz() {
    if (!activeChild.value) {
        showChildForm.value = true;
        return;
    }

    quranQuizIndex.value = 0;
    quranQuizCorrect.value = 0;
    quranQuizAnswer.value = null;
    quranQuizState.value = 'active';
    playSound('tap');
}

function answerQuranQuestion(option) {
    if (quranQuizState.value !== 'active' || quranQuizAnswer.value) return;

    const correct = option === currentQuranQuestion.value.answer;
    quranQuizAnswer.value = { option, correct };
    if (correct) quranQuizCorrect.value += 1;
    playSound(correct ? 'correct' : 'incorrect');
}

function advanceQuranQuiz() {
    if (quranQuizIndex.value < quranStage.value.questions.length - 1) {
        quranQuizIndex.value += 1;
        quranQuizAnswer.value = null;
        return;
    }

    quranQuizState.value = 'result';
    if (quranQuizCorrect.value >= 4 && activeChild.value) {
        if (!completedQuranStages.value.includes(selectedQuranStage.value)) {
            completedQuranStages.value = [...completedQuranStages.value, selectedQuranStage.value].sort();
            const progressKey = `pulau-angka-quran-course-${activeChild.value.id}`;
            window.localStorage.setItem(progressKey, completedQuranStages.value.join(','));
        }
        playSound('complete');
    }
}

function continueQuranCourse() {
    const nextStage = quranStages.find((stage) => stage.id > selectedQuranStage.value
        && !completedQuranStages.value.includes(stage.id));

    if (nextStage) {
        selectedQuranStage.value = nextStage.id;
        selectedHijaiyah.value = hijaiyahLetters[0];
    }

    quranQuizState.value = 'intro';
}

function submitQuranSource() {
    quranSourceForm.post('/quran-sources', {
        preserveScroll: true,
        onSuccess: () => quranSourceForm.reset(),
    });
}

async function loadQuranCatalog() {
    quranCatalogLoading.value = true;
    quranCatalogError.value = '';

    try {
        const response = await fetch('/quran-sources/catalog', {
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
        });
        const catalog = await response.json();

        if (!response.ok) {
            throw new Error(catalog.message || `Permintaan katalog gagal (${response.status}).`);
        }

        quranTranslations.value = catalog.translations;
        quranReciters.value = catalog.reciters;
        quranCatalogError.value = catalog.errors.join(' ');
    } catch (error) {
        quranCatalogError.value = error instanceof Error
            ? `Katalog tidak dapat dimuat: ${error.message}`
            : 'Katalog tidak dapat dimuat. Coba lagi atau isi sumber secara manual.';
    } finally {
        quranCatalogLoading.value = false;
    }
}

function chooseQuranTranslation() {
    const translation = quranTranslations.value.find((item) => item.key === selectedQuranTranslation.value);
    if (!translation) return;

    quranSourceForm.text_source = `QuranEnc — ${translation.title} (versi ${translation.version})`;
    quranSourceForm.text_source_url = `https://quranenc.com/id/browse/${encodeURIComponent(translation.key)}`;
}

function chooseQuranReciter() {
    const reciter = quranReciters.value.find((item) => item.identifier === selectedQuranReciter.value);
    if (!reciter) return;

    quranSourceForm.audio_source = `AlQuran Cloud — ${reciter.englishName} (${reciter.identifier})`;
}

function reviewQuranSource(submission, decision) {
    quranReviewForm.decision = decision;
    quranReviewForm.review_note = quranReviewNotes.value[submission.id] ?? '';
    quranReviewForm.post(`/quran-sources/${submission.id}/review`, {
        preserveScroll: true,
        onSuccess: () => {
            quranReviewNotes.value[submission.id] = '';
            quranReviewForm.reset();
        },
    });
}

function chooseStudySubject(slug) {
    subjectSlug.value = slug;
    selectedTopic.value = Object.keys(props.subjects[slug].topics)[0];
    playSound('tap');
}

function phaseLabel(grades) {
    const phases = [...new Set(grades.map((grade) => grade <= 2 ? 'A' : grade <= 4 ? 'B' : 'C'))];
    return phases.join('–');
}

function startTopicChallenge(item) {
    subjectSlug.value = item.subject;
    selectedTopic.value = item.slug;
    const level = item.progress?.levels?.find((island) => island.unlocked)?.number ?? 1;
    openChallenge(item.slug, level);
}

function selectRegion(region) {
    playSound('tap');
    selectedTopic.value = region.slug;
}

function openQuestionForm() {
    questionForm.subject = subjectSlug.value;
    questionForm.topic = selectedRegion.value?.slug ?? Object.keys(activeSubject.value?.topics ?? {})[0];
    questionForm.level = islandLevels.value.find((island) => island.unlocked)?.number ?? 1;
    questionForm.prompt = '';
    questionForm.options = ['', '', '', ''];
    correctOptionIndex.value = 0;
    questionForm.clearErrors();
    showQuestionForm.value = true;
}

function createParentQuestion() {
    questionForm.answer = questionForm.options[correctOptionIndex.value];
    questionForm.post('/parent-questions', {
        onSuccess: () => {
            showQuestionForm.value = false;
            questionForm.reset('prompt', 'options', 'answer');
            playSound('complete');
        },
    });
}

function openChallenge(slug, level) {
    if (!activeChild.value) {
        showChildForm.value = true;
        return;
    }

    const island = topics.value.find((region) => region.slug === slug)?.progress?.levels
        .find((item) => item.number === level);
    if (!island?.unlocked) return;

    playSound('tap');
    getAudioContext();
    router.get(`/challenges/${subjectSlug.value}/${slug}/${level}`, {}, { preserveScroll: true });
}

function checkAnswer() {
    if (!pickedAnswer.value || !question.value) return;
    answers.value[question.value.id] = pickedAnswer.value;
    answerChecked.value = true;
    playSound(isCorrect.value ? 'correct' : 'incorrect');
}

function nextQuestion() {
    if (activeQuestionIndex.value + 1 >= questions.value.length) {
        challengeForm.answers = { ...answers.value };
        challengeForm.challenge_token = props.activeChallenge.token;
        challengeForm.post(`/challenges/${subjectSlug.value}/${selectedTopic.value}/${props.activeChallenge.level}/complete`, {
            preserveScroll: true,
            onSuccess: () => {
                view.value = 'map';
                selectedTopic.value = null;
                showResult.value = true;
                playSound('complete');
            },
        });
        return;
    }

    playSound('tap');
    activeQuestionIndex.value += 1;
    pickedAnswer.value = null;
    answerChecked.value = false;
}

function chooseOption(option) {
    if (!answerChecked.value) {
        pickedAnswer.value = option;
        playSound('tap');
    }
}

function goDashboard() {
    view.value = 'dashboard';
    selectedTopic.value = null;
    playSound('menu');
}

function goMap() {
    view.value = 'map';
    playSound('menu');
}

function goBackToMap() {
    router.get('/', {}, { preserveScroll: true });
}
</script>

<template>
    <main class="app-shell" :style="{ '--subject-color': activeSubject?.color || '#f49a62', '--subject-soft': activeSubject?.soft || '#fff0e4' }" @pointerdown.capture="resumeMusicOnInteraction" @keydown.capture="resumeMusicOnInteraction">
        <div class="ocean-glow ocean-glow-one"></div>
        <div class="ocean-glow ocean-glow-two"></div>

        <header class="topbar">
            <button class="brand" aria-label="Pulau Angka" @click="view = parent ? 'map' : 'account'">
                <span class="brand-mark">🐢</span>
                <span>Pulau Angka</span>
                <small>petualangan belajar</small>
            </button>
            <div v-if="parent" class="header-actions">
                <button class="audio-settings-toggle" aria-label="Pengaturan audio" @click="showAudioSettings = true">
                    ⚙️ <span>Atur suara</span>
                </button>
                <button class="sound-toggle" @click="toggleSound" :aria-label="soundOn ? 'Matikan suara' : 'Nyalakan suara'">
                    {{ soundOn ? '♫' : '♪' }} <span>{{ soundOn ? 'Suara on' : 'Suara off' }}</span>
                </button>
                <button class="music-toggle" @click="toggleMusic" :aria-label="musicOn ? 'Matikan musik' : 'Nyalakan musik'">
                    🎼 <span>{{ musicOn ? 'Musik on' : 'Musik off' }}</span>
                </button>
                <button class="parent-chip" @click="goDashboard">
                    <span class="parent-avatar">👩🏻</span>
                    <span><small>ORANG TUA</small><strong>{{ parent.name }}</strong></span>
                    <span class="down-caret">⌄</span>
                </button>
                <button class="logout-button" @click="logout">Keluar</button>
            </div>
            <div v-else class="secure-note"><span>🔒</span> Ruang aman untuk keluarga</div>
        </header>

        <template v-if="!parent">
            <section class="account-page">
                <div class="account-story">
                    <div class="story-bubble bubble-one">★</div>
                    <div class="story-bubble bubble-two">✦</div>
                    <div class="story-turtle">🐢</div>
                    <span class="story-wave">~ ~ ~ ~ ~</span>
                    <p class="eyebrow">BELAJAR JADI PETUALANGAN</p>
                    <h1>Setiap anak punya<br><em>pulau untuk dijelajahi.</em></h1>
                    <p class="story-copy">Buat ruang belajar keluarga. Si kecil mengumpulkan bintang sambil menjelajahi matematika, sempoa, dan bahasa Inggris.</p>
                    <div class="story-subjects">
                        <span>🧮 Matematika</span><span>🧿 Sempoa</span><span>🌈 English</span>
                    </div>
                    <div class="story-islands"><span>🌴</span><span>🏝️</span><span>🌴</span></div>
                </div>
                <div class="account-card">
                    <div class="card-sparkle">✦</div>
                    <p class="eyebrow">{{ authMode === 'register' ? 'MULAI PETUALANGAN' : 'SENANG BERTEMU LAGI' }}</p>
                    <h2>{{ authMode === 'register' ? 'Buat akun orang tua' : 'Masuk ke akun' }}</h2>
                    <p class="form-intro">{{ authMode === 'register' ? 'Simpan profil dan capaian belajar keluarga.' : 'Lanjutkan petualangan belajarmu.' }}</p>

                    <form v-if="authMode === 'register'" class="account-form" @submit.prevent="registerParent">
                        <label>Nama orang tua<input v-model="registerForm.name" autocomplete="name" placeholder="Contoh: Bunda Nara" required></label>
                        <p v-if="registerForm.errors.name" class="field-error">{{ registerForm.errors.name }}</p>
                        <label>Email<input v-model="registerForm.email" type="email" autocomplete="email" placeholder="nama@email.com" required></label>
                        <p v-if="registerForm.errors.email" class="field-error">{{ registerForm.errors.email }}</p>
                        <label>Kata sandi<input v-model="registerForm.password" type="password" autocomplete="new-password" placeholder="Minimal 8 karakter" required minlength="8"></label>
                        <label>Ulangi kata sandi<input v-model="registerForm.password_confirmation" type="password" autocomplete="new-password" placeholder="Ketik ulang kata sandi" required></label>
                        <p v-if="registerForm.errors.password" class="field-error">{{ registerForm.errors.password }}</p>
                        <button class="primary-button full-button" :disabled="registerForm.processing">
                            {{ registerForm.processing ? 'Menyimpan...' : 'Buat akun keluarga' }} <span>→</span>
                        </button>
                    </form>

                    <form v-else class="account-form" @submit.prevent="loginParent">
                        <label>Email<input v-model="loginForm.email" type="email" autocomplete="email" placeholder="nama@email.com" required></label>
                        <p v-if="loginForm.errors.email" class="field-error">{{ loginForm.errors.email }}</p>
                        <label>Kata sandi<input v-model="loginForm.password" type="password" autocomplete="current-password" placeholder="Kata sandi" required></label>
                        <label class="remember-label"><input v-model="loginForm.remember" type="checkbox"> Ingat saya di perangkat ini</label>
                        <button class="primary-button full-button" :disabled="loginForm.processing">
                            {{ loginForm.processing ? 'Memeriksa...' : 'Masuk' }} <span>→</span>
                        </button>
                    </form>
                    <p class="switch-auth">
                        {{ authMode === 'register' ? 'Sudah punya akun?' : 'Belum punya akun?' }}
                        <button @click="authMode = authMode === 'register' ? 'login' : 'register'">
                            {{ authMode === 'register' ? 'Masuk di sini' : 'Buat akun' }}
                        </button>
                    </p>
                    <div class="privacy-note"><span>🛡️</span><span>Data profil anak tersimpan aman dan hanya dapat dilihat keluarga.</span></div>
                </div>
            </section>
        </template>

        <template v-else>
            <section class="family-bar">
                <div class="child-switcher">
                    <span class="switcher-label">PETUALANG</span>
                    <button v-for="child in children" :key="child.id" class="child-avatar-button" :class="{ chosen: child.id === selectedChildId }" :aria-label="`Pilih ${child.name}`" @click="selectChild(child)">
                        {{ child.avatar }}
                    </button>
                    <button class="add-child-mini" aria-label="Tambah profil anak" @click="showChildForm = true">+</button>
                </div>
                <div v-if="activeChild" class="player-hud" :title="`${stats.stars || 0} bintang × 10 XP`">
                    <span class="player-hud-avatar">{{ activeChild.avatar }}</span>
                    <div class="player-hud-info">
                        <div class="player-hud-name"><strong>{{ activeChild.name }}</strong><span>LEVEL {{ playerLevel }}</span></div>
                        <small>Kelas {{ activeChild.grade }} · {{ playerXp }} XP</small>
                        <span class="player-level-track"><i :style="{ width: `${levelXpProgress}%` }"></i></span>
                    </div>
                </div>
                <div class="family-quick-stats">
                    <span class="streak-chip">🔥 <b>{{ stats.challengeCount ? 'Terus semangat!' : 'Mulai hari ini' }}</b></span>
                    <span class="star-chip">⭐ <b>{{ stats.stars || 0 }}</b></span>
                </div>
            </section>

            <nav class="subject-nav" aria-label="Pilih pelajaran">
                <button :class="{ selected: view === 'learning' || view === 'lesson' }" @click="goLearning">
                    <span>📚</span>Pusat Belajar
                </button>
                <button :class="{ selected: view === 'quran-learning' || view === 'quran-review' }" @click="openQuranLearning">
                    <span>📿</span>Belajar Qur’an
                </button>
                <button :class="{ selected: view === 'map' || view === 'challenge' }" @click="goMap">
                    <span>🗺️</span>Dunia Petualangan
                </button>
                <button class="parent-nav-link" :class="{ selected: view === 'dashboard' || view === 'profiles' }" @click="goDashboard">
                    <span>📊</span>Capaian
                </button>
                <button class="parent-nav-link" @click="playSound('menu'); showQuestionForm = true">
                    <span>✏️</span>Bank soal
                </button>
            </nav>

            <section v-if="view === 'learning'" class="learning-page">
                <div class="learning-hero">
                    <div class="learning-hero-copy">
                        <p class="eyebrow">PUSAT PEMBELAJARAN</p>
                        <h1>Petualangan seru, {{ childName }}! <span>✨</span></h1>
                        <p>Setiap pelajaran adalah pulau baru. Jelajahi dunia, selesaikan misi, dan kumpulkan bintang.</p>
                        <div class="learning-hero-rewards">
                            <span>⭐ {{ stats.stars || 0 }} bintang</span>
                            <span>🏝️ {{ totalIslandCount }} misi menanti</span>
                        </div>
                        <button class="hero-continue-button" @click="nextIsland ? openChallenge(nextIsland.region.slug, nextIsland.level.number) : view = 'map'">
                            {{ nextIsland ? 'Lanjutkan petualangan' : 'Jelajahi peta' }} <span>→</span>
                        </button>
                    </div>
                    <div class="learning-hero-scene" aria-hidden="true">
                        <span class="scene-sun">☀</span>
                        <span class="scene-cloud scene-cloud-one">☁</span>
                        <span class="scene-cloud scene-cloud-two">☁</span>
                        <span class="scene-island scene-island-back">🌴</span>
                        <span class="scene-island scene-island-front"><b>📚</b></span>
                        <span class="scene-mascot">🐢</span>
                        <span class="scene-sparkle scene-sparkle-one">✦</span>
                        <span class="scene-sparkle scene-sparkle-two">★</span>
                    </div>
                </div>

                <section class="learning-step">
                    <div class="learning-step-heading">
                        <span class="learning-step-number">1</span>
                        <div><h2>Pilih kelas belajar</h2><p>Materi disarankan sesuai fase Kurikulum Merdeka.</p></div>
                        <span v-if="activeChild" class="grade-current">Profil {{ activeChild.name }} · Kelas {{ activeChild.grade }}</span>
                    </div>
                    <div class="grade-picker" role="group" aria-label="Pilih kelas belajar">
                        <button v-for="grade in [1, 2, 3, 4, 5, 6]" :key="grade" :class="{ selected: selectedGrade === grade }" @click="chooseGrade(grade)">
                            <span>{{ grade }}</span><small>Kelas</small>
                        </button>
                    </div>
                    <p class="learning-note">Kelas A (1–2), B (3–4), dan C (5–6) adalah fase pembelajaran. Pilihan kelas menyaring rekomendasi, tetapi tidak mengunci akses ke materi lain.</p>
                </section>

                <section class="learning-step">
                    <div class="learning-step-heading">
                        <span class="learning-step-number">2</span>
                        <div><h2>Pilih dunia pelajaran</h2><p>Pilih mata pelajaran untuk melihat bab dan topik yang sesuai.</p></div>
                    </div>
                    <div class="learning-world-picker">
                        <button v-for="(subject, slug) in subjects" :key="slug" :class="{ selected: subjectSlug === slug }" :style="{ '--world-color': subject.color, '--world-soft': subject.soft }" @click="chooseStudySubject(slug)">
                            <span>{{ subject.emoji }}</span><strong>{{ subject.name }}</strong>
                            <small>{{ Object.keys(subject.topics).length }} topik belajar</small>
                        </button>
                    </div>
                </section>

                <section class="learning-step topic-step">
                    <div class="learning-step-heading">
                        <span class="learning-step-number">3</span>
                        <div><h2>Pilih bab dan topik</h2><p>Kenali topik, lalu pilih latihan atau misi petualangan.</p></div>
                    </div>
                    <div class="learning-topic-grid">
                        <article v-for="item in studyTopics" :key="item.slug" class="learning-topic-card" :style="{ '--world-color': item.color, '--world-soft': item.soft || '#f0f8f4' }">
                            <div class="learning-topic-icon">{{ item.emoji }}</div>
                            <div class="learning-topic-copy">
                                <span class="topic-kind">FASE {{ phaseLabel(item.grades) }} · KELAS {{ item.grades[0] }}–{{ item.grades[item.grades.length - 1] }}</span>
                                <h3>{{ item.name }}</h3>
                                <p>{{ item.description }}</p>
                                <small>{{ item.progress?.completedLevels || 0 }} dari {{ item.island_count }} misi pulau selesai</small>
                            </div>
                            <div class="learning-topic-actions">
                                <button class="learning-secondary-button" @click="openLesson(item)">Pelajari konsep</button>
                                <button class="primary-button" @click="startTopicChallenge(item)">Latihan 20 soal <span>→</span></button>
                                <button class="learning-map-link" @click="openTopicMap(item)">Lihat misi di peta</button>
                            </div>
                        </article>
                        <div v-if="!studyTopics.length" class="learning-empty">Belum ada topik IPAS untuk kelas ini. Coba pilih kelas 3 ke atas atau jelajahi dunia lain.</div>
                    </div>
                </section>
                <div class="learning-roadmap-note"><span>🧭</span><p><strong>Materi awal sesuai fase.</strong> Bab dan topik pada enam dunia ini adalah konten awal; sekolah atau pendamping perlu meninjau kesesuaiannya sebelum digunakan sebagai pemetaan kurikulum resmi.</p></div>
            </section>

            <section v-if="view === 'quran-learning'" class="lesson-page quran-course-page">
                <button class="back-link" @click="goLearning">← Kembali ke Pusat Belajar</button>
                <div class="lesson-heading quran-lesson-heading">
                    <span class="lesson-icon">📿</span>
                    <div><p>JALUR HIJAIYAH · LATIHAN BERTAHAP</p><h1>Belajar membaca Qur’an</h1><span>Belajar bentuk huruf, harakat, dan rangkaian bunyi sedikit demi sedikit.</span></div>
                </div>
                <div class="quran-course-toolbar">
                    <small>Latihan awal orisinal · tanpa ayat dan audio</small>
                    <button class="learning-secondary-button" @click="view = 'quran-review'">Referensi &amp; verifikasi sumber</button>
                </div>
                <div class="quran-course-progress">
                    <div><b>{{ completedQuranStages.length }} dari 4 tahap awal selesai</b><small>{{ activeChild ? `Progres ${activeChild.name} tersimpan di browser ini.` : 'Pilih profil anak untuk menyimpan progres.' }}</small></div>
                    <div class="progress-meter"><span :style="{ width: `${completedQuranStages.length / 4 * 100}%` }"></span></div>
                </div>
                <div class="quran-stage-picker" aria-label="Tahapan belajar">
                    <button v-for="stage in quranStageCards" :key="stage.id" :disabled="!stage.unlocked" :class="{ selected: selectedQuranStage === stage.id, complete: stage.completed, locked: !stage.unlocked }" @click="selectQuranStage(stage)">
                        <span>{{ stage.completed ? '✓' : stage.unlocked ? stage.id : '🔒' }}</span><b>{{ stage.title }}</b><small>{{ stage.summary }}</small>
                    </button>
                </div>
                <article class="lesson-card quran-stage-card">
                    <p class="eyebrow">TAHAP {{ quranStage.id }} · BELAJAR SEBELUM BERLATIH</p>
                    <h2>{{ quranStage.title }}</h2>
                    <p class="quran-stage-instruction">{{ quranStage.lesson }}</p>
                    <template v-if="quranStage.id === 1">
                        <div class="quran-letter-grid" aria-label="Huruf hijaiyah">
                            <button v-for="item in hijaiyahLetters" :key="item.letter" :class="{ selected: selectedHijaiyah.letter === item.letter }" @click="selectedHijaiyah = item">
                                <span lang="ar" dir="rtl">{{ item.letter }}</span><small>{{ item.name }}</small>
                            </button>
                        </div>
                        <div class="quran-selected-letter"><span lang="ar" dir="rtl">{{ selectedHijaiyah.letter }}</span><b>{{ selectedHijaiyah.name }}</b><small>Minta pendamping melafalkan nama huruf ini.</small></div>
                    </template>
                    <div v-else class="quran-examples">
                        <article v-for="example in quranStage.examples" :key="example.text">
                            <span lang="ar" dir="rtl">{{ example.text }}</span><b>{{ example.label }}</b>
                        </article>
                    </div>
                    <p v-if="quranStage.id >= 3" class="quran-practice-note">Contoh rangkaian bunyi ini dibuat untuk latihan membaca, bukan ayat atau kutipan Al-Qur’an.</p>
                    <p v-if="!activeChild" class="quran-practice-note">Buat atau pilih profil anak sebelum memulai kuis dan menyimpan progres.</p>
                    <section class="quran-quiz-card">
                        <template v-if="quranQuizState === 'intro'">
                            <div><b>Latihan tahap ini</b><small>5 soal pilihan. Jawab minimal 4 benar untuk membuka tahap berikutnya.</small></div>
                            <button class="primary-button" :disabled="!activeChild" @click="startQuranQuiz">Mulai latihan <span>→</span></button>
                        </template>
                        <template v-else-if="quranQuizState === 'active' && currentQuranQuestion">
                            <div class="quran-quiz-heading"><span>SOAL {{ quranQuizIndex + 1 }} / {{ quranStage.questions.length }}</span><b>{{ currentQuranQuestion.prompt }}</b></div>
                            <strong class="quran-quiz-display" lang="ar" dir="rtl">{{ currentQuranQuestion.display }}</strong>
                            <div class="quran-answer-options">
                                <button v-for="option in currentQuranQuestion.options" :key="option" :disabled="!!quranQuizAnswer" :class="{ correct: quranQuizAnswer?.option === option && quranQuizAnswer.correct, incorrect: quranQuizAnswer?.option === option && !quranQuizAnswer.correct }" @click="answerQuranQuestion(option)">{{ option }}</button>
                            </div>
                            <div v-if="quranQuizAnswer" class="quran-answer-feedback">
                                <b>{{ quranQuizAnswer.correct ? 'Betul, bagus! ✨' : `Jawaban yang tepat: ${currentQuranQuestion.answer}` }}</b>
                                <button class="learning-secondary-button" @click="advanceQuranQuiz">{{ quranQuizIndex === quranStage.questions.length - 1 ? 'Lihat hasil' : 'Soal berikutnya →' }}</button>
                            </div>
                        </template>
                        <template v-else>
                            <div class="quran-quiz-result">
                                <span>{{ quranQuizCorrect >= 4 ? '🌟' : '💪' }}</span>
                                <b>{{ quranQuizCorrect }} dari {{ quranStage.questions.length }} benar</b>
                                <small>{{ quranQuizCorrect >= 4 ? 'Tahap berhasil diselesaikan!' : 'Ulangi materinya, lalu coba lagi.' }}</small>
                            </div>
                            <button v-if="quranQuizCorrect >= 4 && selectedQuranStage < 4" class="primary-button" @click="continueQuranCourse">Lanjut ke tahap berikutnya <span>→</span></button>
                            <button v-else-if="quranQuizCorrect >= 4" class="learning-secondary-button" @click="view = 'quran-review'">Lihat status verifikasi tahap ayat</button>
                            <button v-else class="learning-secondary-button" @click="startQuranQuiz">Ulangi latihan</button>
                        </template>
                    </section>
                    <p class="quran-practice-note">Ini materi latihan awal yang orisinal. Pelafalan perlu didampingi orang tua/guru dan ditinjau ahli; aplikasi belum menyediakan audio huruf atau penilaian tajwid otomatis.</p>
                </article>
            </section>

            <section v-if="view === 'lesson' && activeLesson" class="lesson-page">
                <button class="back-link" @click="goLearning">← Kembali ke Pusat Belajar</button>
                <div class="lesson-heading" :style="{ '--subject-color': activeLesson.color, '--subject-soft': activeLesson.soft }">
                    <span class="lesson-icon">{{ activeLesson.emoji }}</span>
                    <div><p>{{ activeLesson.subjectName }} · FASE {{ phaseLabel(activeLesson.grades) }} · KELAS {{ activeLesson.grades[0] }}–{{ activeLesson.grades[activeLesson.grades.length - 1] }}</p><h1>{{ activeLesson.name }}</h1><span>{{ activeLesson.description }}</span></div>
                </div>
                <article class="lesson-card">
                    <p class="eyebrow">BELAJAR SEBELUM BERLATIH</p>
                    <h2>{{ activeLesson.objective }}</h2>
                    <section><h3>Materi singkat</h3><p>{{ activeLesson.lesson }}</p></section>
                    <section class="lesson-example"><h3>Contoh</h3><p>{{ activeLesson.example }}</p></section>
                    <div class="lesson-next-step"><span>🌟</span><div><b>Siap mencoba?</b><small>Latihan ini berisi 20 soal. Kamu boleh mengulangnya kapan saja.</small></div><button class="primary-button" @click="startTopicChallenge(activeLesson)">Mulai latihan <span>→</span></button></div>
                    <button class="learning-map-link" @click="openTopicMap(activeLesson)">Atau lihat misi topik ini di peta →</button>
                </article>
            </section>

            <section v-if="view === 'quran-review'" class="lesson-page quran-review-page">
                <button class="back-link" @click="goQuranLearning">← Kembali ke Belajar Qur’an</button>
                <div class="lesson-heading quran-lesson-heading">
                    <span class="lesson-icon">📿</span>
                    <div><p>QUR’AN ADVENTURE · STATUS PERSIAPAN</p><h1>Alur verifikasi konten</h1><span>Ayat dan audio tidak akan dipublikasikan sebelum semua pemeriksaan wajib selesai.</span></div>
                </div>
                <article class="lesson-card">
                    <div class="verification-list">
                        <div><span>1</span><div><b>Sumber teks Al-Qur’an</b><p>Referensi tepercaya, nomor surat/ayat, teks Arab, dan tanda baca harus dicocokkan.</p></div><strong>{{ quranSourceStatus }}</strong></div>
                        <div><span>2</span><div><b>Audio dan hak penggunaan</b><p>Identitas qari, sumber, lisensi/persetujuan, serta pemetaan audio per ayat perlu dicatat.</p></div><strong>{{ quranSourceStatus }}</strong></div>
                        <div><span>3</span><div><b>Peninjauan isi oleh ahli</b><p>Peninjau yang ditunjuk perlu memastikan keahliannya untuk memeriksa teks, tajwid, makharij, dan panduan sebelum publikasi.</p></div><strong>{{ isQuranReviewer ? 'Peninjau terdaftar' : 'Menunggu peninjau' }}</strong></div>
                        <div><span>4</span><div><b>Privasi dan persetujuan</b><p>Fitur rekaman membutuhkan izin orang tua, pembatasan akses, masa simpan, dan opsi penghapusan.</p></div><strong>Belum disiapkan</strong></div>
                    </div>
                    <p class="verification-footnote">Pengajuan hanya menyimpan metadata referensi teks dan audio. Tidak ada teks ayat, berkas audio, rekaman anak, atau penilaian tajwid yang dikumpulkan atau ditampilkan.</p>
                    <section class="quran-api-catalog">
                        <div><b>Katalog metadata dari API publik</b><small>Memuat daftar terjemahan dan nama qari saja; tidak mengambil teks ayat atau berkas audio.</small></div>
                        <button class="learning-secondary-button" :disabled="quranCatalogLoading" @click="loadQuranCatalog">
                            {{ quranCatalogLoading ? 'Memuat katalog…' : 'Muat pilihan API' }}
                        </button>
                        <p v-if="quranCatalogError" class="quran-catalog-error" role="alert">{{ quranCatalogError }}</p>
                        <template v-if="quranTranslations.length || quranReciters.length">
                            <label v-if="quranTranslations.length">Terjemahan Indonesia dari QuranEnc
                                <select v-model="selectedQuranTranslation" @change="chooseQuranTranslation">
                                    <option value="">Pilih terjemahan...</option>
                                    <option v-for="item in quranTranslations" :key="item.key" :value="item.key">{{ item.title }} · v{{ item.version }}</option>
                                </select>
                            </label>
                            <label v-if="quranReciters.length">Nama qari dari AlQuran Cloud
                                <select v-model="selectedQuranReciter" @change="chooseQuranReciter">
                                    <option value="">Pilih qari...</option>
                                    <option v-for="item in quranReciters" :key="item.identifier" :value="item.identifier">{{ item.englishName }} · {{ item.name }}</option>
                                </select>
                            </label>
                        </template>
                        <small class="quran-catalog-note">Katalog API tidak membuktikan lisensi penggunaan ulang. Pastikan hak penggunaan audio secara terpisah sebelum mengajukan untuk ditinjau.</small>
                    </section>
                    <form class="quran-source-form" @submit.prevent="submitQuranSource">
                        <h2>Ajukan sumber untuk ditinjau</h2>
                        <label>Nama sumber teks <input v-model="quranSourceForm.text_source" maxlength="180" required placeholder="Nama penerbit atau mushaf rujukan"></label>
                        <small v-if="quranSourceForm.errors.text_source" class="field-error">{{ quranSourceForm.errors.text_source }}</small>
                        <label>Tautan referensi teks <input v-model="quranSourceForm.text_source_url" type="url" maxlength="2048" required placeholder="https://..."></label>
                        <small v-if="quranSourceForm.errors.text_source_url" class="field-error">{{ quranSourceForm.errors.text_source_url }}</small>
                        <label>Nama sumber audio / qari <input v-model="quranSourceForm.audio_source" maxlength="180" required placeholder="Referensi saja, tanpa unggah audio"></label>
                        <small v-if="quranSourceForm.errors.audio_source" class="field-error">{{ quranSourceForm.errors.audio_source }}</small>
                        <label>Lisensi atau izin penggunaan audio <input v-model="quranSourceForm.audio_license" maxlength="180" required placeholder="Tulis keterangan lisensi/izin"></label>
                        <small v-if="quranSourceForm.errors.audio_license" class="field-error">{{ quranSourceForm.errors.audio_license }}</small>
                        <button class="learning-secondary-button" :disabled="quranSourceForm.processing">Kirim untuk ditinjau</button>
                    </form>
                    <section class="quran-submissions">
                        <h2>{{ isQuranReviewer ? 'Antrean tinjauan sumber' : 'Pengajuan sumber saya' }}</h2>
                        <p v-if="!quranSources.length" class="insight-empty">Belum ada pengajuan sumber.</p>
                        <article v-for="submission in quranSources" :key="submission.id" class="quran-submission">
                            <div class="quran-submission-heading"><b>{{ submission.textSource }}</b><span :class="`quran-status quran-status-${submission.status}`">{{ submission.status === 'pending' ? 'Menunggu tinjauan' : submission.status === 'approved' ? 'Metadata disetujui' : 'Perlu perbaikan' }}</span></div>
                            <small v-if="submission.submittedBy">Diajukan oleh {{ submission.submittedBy }} · {{ submission.submittedAt }}</small>
                            <a :href="submission.textSourceUrl" target="_blank" rel="noopener noreferrer">Buka referensi teks (metadata) ↗</a>
                            <small>Sumber audio: {{ submission.audioSource }} · Lisensi: {{ submission.audioLicense }}</small>
                            <small v-if="submission.reviewedBy">Ditinjau oleh {{ submission.reviewedBy }}</small>
                            <p v-if="submission.reviewNote" class="quran-review-note">{{ submission.reviewNote }}</p>
                            <template v-if="submission.canReview && submission.status === 'pending'">
                                <label>Catatan peninjau <textarea v-model="quranReviewNotes[submission.id]" maxlength="1000" placeholder="Wajib diisi jika meminta perbaikan"></textarea></label>
                                <small v-if="quranReviewForm.errors.review_note" class="field-error">{{ quranReviewForm.errors.review_note }}</small>
                                <div class="quran-review-actions">
                                    <button class="learning-secondary-button" :disabled="quranReviewForm.processing" @click="reviewQuranSource(submission, 'approved')">Setujui metadata</button>
                                    <button class="learning-map-link" :disabled="quranReviewForm.processing" @click="reviewQuranSource(submission, 'rejected')">Minta perbaikan</button>
                                </div>
                            </template>
                            <small v-else-if="isQuranReviewer && submission.status === 'pending'">Pengajuan ini menunggu peninjau lain.</small>
                        </article>
                    </section>
                    <p class="verification-footnote">Persetujuan ini hanya menandai sumber metadata sebagai telah ditinjau; persetujuan tidak memublikasikan ayat maupun audio. Konten hanya dapat ditambahkan setelah proses verifikasi isi dan hak penggunaan terpisah.</p>
                </article>
            </section>

            <section v-if="view === 'map'" class="welcome">
                <div>
                    <p class="eyebrow">{{ activeSubject?.name }} · PETA PETUALANGAN</p>
                    <h1>Hai, {{ childName }}! <span class="wave-hello">👋</span></h1>
                    <p>Jelajahi {{ totalIslandCount }} pulau tantangan. Satu pulau, satu langkah hebat!</p>
                </div>
                <div class="daily-mission">
                    <span class="mission-icon">🧭</span>
                    <div><small>MISI HARI INI</small><strong>{{ stats.challengeCount ? 'Petualangan berlanjut!' : 'Tuntaskan tantangan pertama' }}</strong></div>
                    <span class="mission-count">{{ stats.challengeCount }} <small>selesai</small></span>
                </div>
            </section>

            <section v-if="view === 'map'" class="map-layout">
                <aside class="region-menu" aria-label="Menu wilayah">
                    <div class="region-menu-heading"><span>🧭</span><div><b>Jelajahi wilayah</b><small>{{ topics.length }} wilayah tersedia</small></div></div>
                    <button v-for="region in topics" :key="region.slug" :class="{ selected: selectedTopic === region.slug }" @click="selectRegion(region)">
                        <span class="region-menu-emoji">{{ region.emoji }}</span>
                        <span class="region-menu-name"><strong>{{ region.name }}</strong><small>{{ region.progress?.completedLevels || 0 }} / {{ region.island_count }} pulau</small></span>
                        <span class="region-menu-arrow">›</span>
                    </button>
                </aside>
                <div class="map-board">
                    <div class="map-board-top">
                        <div><span class="map-kicker">WILAYAH PETUALANGAN</span><h2>{{ selectedRegion?.name }} <span>{{ selectedRegion?.emoji }}</span></h2></div>
                        <div class="map-progress"><span>PULAU DIJELAJAHI</span><strong>{{ selectedRegion?.progress?.completedLevels || 0 }}<small> / {{ selectedRegion?.island_count }} pulau</small></strong></div>
                    </div>
                    <div class="archipelago">
                        <svg class="map-route" viewBox="0 0 800 360" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M75 100 C200 35 360 35 720 100 C760 190 590 225 400 195 C220 165 130 225 75 265" fill="none" stroke="#50ad9d" stroke-width="15" stroke-linecap="round" stroke-dasharray="2 19" opacity=".46"/>
                            <path d="M75 100 C200 35 360 35 720 100 C760 190 590 225 400 195 C220 165 130 225 75 265" fill="none" stroke="#fff" stroke-width="7" stroke-linecap="round" stroke-dasharray="3 18" opacity=".82"/>
                        </svg>
                        <div class="map-cloud cloud-left">☁</div><div class="map-cloud cloud-right">☁</div>
                        <div class="level-grid">
                            <button v-for="(island, index) in islandLevels" :key="island.number" class="challenge-island" :class="{ completed: island.completed, locked: !island.unlocked, 'island-current': island.unlocked && !island.completed }" :disabled="!island.unlocked" :style="{ '--island-delay': `${index * 45}ms` }" :aria-label="`Pulau ${island.number}${island.completed ? ', sudah selesai' : island.unlocked ? ', terbuka' : ', terkunci'}`" @click="openChallenge(selectedRegion.slug, island.number)">
                                <span class="island-palm">{{ index % 2 ? '🌴' : '🌳' }}</span>
                                <span class="island-land"><span class="island-subject-icon">{{ island.completed ? '✓' : island.unlocked ? island.number : '🔒' }}</span></span>
                                <span class="island-caption"><strong>Pulau {{ island.number }}</strong><small>{{ island.completed ? `${island.bestStars} ★ · ${island.bestScore}%` : island.unlocked ? 'Mulai tantangan' : 'Selesaikan pulau sebelumnya' }}</small></span>
                            </button>
                        </div>
                        <div class="map-guide"><span>🐢</span><div><b>{{ activeChild ? `${activeChild.name},` : 'Ayo,' }} pilih pulau!</b><small>Semua tantangan bisa dicoba lagi.</small></div></div>
                        <div class="map-seagull">✦　　✧</div>
                    </div>
                </div>
                <aside class="map-sidebar">
                    <article class="next-card">
                        <div class="next-card-head"><span class="next-badge">✦</span><span>REKOMENDASI</span><span class="spark">✧</span></div>
                        <template v-if="nextIsland">
                            <div class="recommended-icon">{{ nextIsland.region.emoji }}</div>
                            <p class="recommend-label">{{ nextIsland.region.name }} · PULAU {{ nextIsland.level.number }}</p>
                            <h3>{{ nextIsland.level.completed ? 'Ulangi tantangan' : 'Petualangan berikutnya' }}</h3>
                            <p class="recommend-copy">{{ nextIsland.region.description }}</p>
                            <button class="primary-button" @click="openChallenge(nextIsland.region.slug, nextIsland.level.number)">Mainkan pulau ini <span>→</span></button>
                        </template>
                        <template v-else>
                            <div class="recommended-icon">🏆</div>
                            <p class="recommend-label">WILAYAH SELESAI</p>
                            <h3>Hebat, semua pulau!</h3>
                            <p class="recommend-copy">Pilih pelajaran lain untuk membuka petualangan baru.</p>
                        </template>
                    </article>
                    <article class="mini-progress-card">
                        <div class="mini-progress-title"><span>🌟</span><b>Perjalanan {{ childName }}</b></div>
                        <div class="progress-meter"><span :style="{ width: `${Math.min((selectedRegion?.progress?.completedLevels || 0) / Math.max(selectedRegion?.island_count || 1, 1) * 100, 100)}%` }"></span></div>
                        <div class="meter-foot"><span>{{ selectedRegion?.progress?.completedLevels || 0 }} dari {{ selectedRegion?.island_count }} pulau</span><b>{{ Math.round((selectedRegion?.progress?.completedLevels || 0) / Math.max(selectedRegion?.island_count || 1, 1) * 100) }}%</b></div>
                    </article>
                    <article class="question-maker-card">
                        <div><span>✏️</span><div><b>Soal buatan orang tua</b><small>{{ Object.entries(manualQuestionCounts).filter(([key]) => key.startsWith(`${subjectSlug}.${selectedRegion?.slug}.`)).reduce((count, [, total]) => count + Number(total), 0) }} soal di wilayah ini</small></div></div>
                        <button class="primary-button" @click="openQuestionForm">＋ Buat soal manual</button>
                    </article>
                    <button class="report-link" @click="goDashboard">Lihat semua capaian <span>→</span></button>
                </aside>
            </section>

            <section v-if="view === 'challenge' && topic && question && activeChallenge" class="challenge-page">
                <button class="back-link" @click="goBackToMap">← Kembali ke peta</button>
                <div class="challenge-heading">
                    <span class="challenge-topic-icon">{{ topic.emoji }}</span>
                    <div><p>{{ activeSubject?.name }} · PULAU {{ activeChallenge.level }} DARI {{ selectedRegion?.island_count }}</p><h1>{{ topic.name }}</h1><span>{{ topic.description }}</span></div>
                    <span class="challenge-turtle">🐢</span>
                </div>
                <div class="question-card">
                    <div class="question-progress">
                        <span>SOAL {{ activeQuestionIndex + 1 }} <small>/ {{ questions.length }}</small></span>
                        <div class="challenge-timer" role="timer" :aria-label="`Waktu pengerjaan ${challengeElapsedLabel}`" aria-live="off"><span>⏱️</span><strong>{{ challengeElapsedLabel }}</strong></div>
                        <div class="question-dots"><i v-for="(_, index) in questions" :key="index" :class="{ done: index < activeQuestionIndex || answers[questions[index].id], current: index === activeQuestionIndex }"></i></div>
                    </div>
                    <div class="question-art">{{ activeSubject?.emoji }}</div>
                    <p class="question-hint">Pilih jawaban yang paling tepat</p>
                    <h2>{{ question.prompt }}</h2>
                    <div class="answer-options">
                        <button v-for="(option, index) in question.options" :key="option" class="answer-option" :class="{ picked: pickedAnswer === option, correct: answerChecked && option === question.answer, incorrect: answerChecked && pickedAnswer === option && !isCorrect }" @click="chooseOption(option)">
                            <span class="option-letter">{{ ['A', 'B', 'C', 'D'][index] }}</span><strong>{{ option }}</strong>
                            <span v-if="answerChecked && option === question.answer" class="answer-mark">✓</span>
                            <span v-else-if="answerChecked && pickedAnswer === option" class="answer-mark">↻</span>
                        </button>
                    </div>
                    <div v-if="answerChecked" class="answer-feedback" :class="{ 'feedback-correct': isCorrect, 'feedback-wrong': !isCorrect }">
                        <span>{{ isCorrect ? '🎉' : '💡' }}</span>
                        <div><b>{{ isCorrect ? 'Hebat, jawabanmu benar!' : 'Belum tepat, coba ingat lagi ya.' }}</b><small v-if="!isCorrect">Jawaban yang benar: {{ question.answer }}</small></div>
                    </div>
                    <div class="question-footer">
                        <span>⭐ Jawab dengan teliti, bintang menantimu!</span>
                        <button v-if="!answerChecked" class="primary-button check-button" :disabled="!pickedAnswer" @click="checkAnswer">Periksa jawaban <span>→</span></button>
                        <button v-else class="primary-button check-button" :disabled="challengeForm.processing" @click="nextQuestion">{{ activeQuestionIndex === questions.length - 1 ? 'Selesaikan tantangan' : 'Soal berikutnya' }} <span>→</span></button>
                    </div>
                </div>
            </section>

            <section v-if="view === 'dashboard'" class="dashboard-page">
                <div class="dashboard-heading">
                    <div><p class="eyebrow">RUANG ORANG TUA</p><h1>Capaian {{ activeChild?.name || 'belajar' }} <span>✨</span></h1><p>Pantau perjalanan belajar dan rayakan setiap langkah kecil.</p></div>
                    <button class="primary-button" @click="showChildForm = true">＋ Tambah profil anak</button>
                </div>
                <div v-if="children.length" class="dashboard-child-tabs">
                    <button v-for="child in children" :key="child.id" :class="{ active: child.id === selectedChildId }" @click="selectChild(child)"><span>{{ child.avatar }}</span>{{ child.name }} <small>Kelas {{ child.grade }}</small></button>
                </div>
                <div v-else class="empty-children">
                    <span>🧒</span><div><b>Belum ada profil anak</b><p>Buat profil untuk mulai mencatat capaian belajar.</p></div><button class="primary-button" @click="showChildForm = true">Buat profil anak</button>
                </div>
                <template v-if="activeChild">
                    <div class="stat-grid">
                        <article class="stat-card stat-challenges"><span class="stat-icon">🏝️</span><div><small>TANTANGAN SELESAI</small><strong>{{ stats.challengeCount || 0 }}</strong><p>petualangan dituntaskan</p></div><span class="stat-doodle">✦</span></article>
                        <article class="stat-card stat-accuracy"><span class="stat-icon">🎯</span><div><small>KETEPATAN JAWABAN</small><strong>{{ stats.accuracy || 0 }}<small>%</small></strong><p>dari {{ stats.questionCount || 0 }} jawaban</p></div><span class="stat-doodle">〰</span></article>
                        <article class="stat-card stat-stars"><span class="stat-icon">⭐</span><div><small>BINTANG TERKUMPUL</small><strong>{{ stats.stars || 0 }}</strong><p>hadiah dari usaha hebat</p></div><span class="stat-doodle">✧</span></article>
                    </div>
                    <div class="weekly-insights">
                        <section class="panel weekly-panel">
                            <div class="panel-heading"><div><p>RINGKASAN MINGGU INI</p><h2>Konsistensi belajar</h2></div><span class="panel-emoji">📅</span></div>
                            <div class="weekly-metrics">
                                <div><strong>{{ weeklyStats.activeDays || 0 }}<small>/7</small></strong><span>hari aktif</span></div>
                                <div><strong>{{ weeklyStats.sessions || 0 }}</strong><span>tantangan selesai</span></div>
                                <div><strong>{{ weeklyStats.accuracy || 0 }}<small>%</small></strong><span>ketepatan · {{ weeklyStats.questionCount || 0 }} soal</span></div>
                            </div>
                        </section>
                        <section class="panel recommendation-panel">
                            <div class="panel-heading"><div><p>LANGKAH BERIKUTNYA</p><h2>Rekomendasi belajar</h2></div><span class="panel-emoji">🧭</span></div>
                            <button v-if="learningRecommendation" class="recommendation-link" @click="openDashboardTopic(learningRecommendation)">
                                <span>{{ learningRecommendation.emoji }}</span>
                                <span><b>{{ learningRecommendation.name }}</b><small>{{ learningRecommendation.subjectName }} · {{ learningRecommendation.reason }}</small></span>
                                <strong>Belajar →</strong>
                            </button>
                            <p v-else class="insight-empty">Tambahkan profil anak untuk mendapat rekomendasi belajar.</p>
                        </section>
                        <section class="panel review-panel">
                            <div class="panel-heading"><div><p>ULANGI AGAR MAKIN KUAT</p><h2>Topik untuk ditinjau</h2></div><span class="panel-emoji">💡</span></div>
                            <button v-for="entry in reviewTopics" :key="`${entry.subject}-${entry.topic}`" class="review-topic-link" @click="openDashboardTopic(entry)">
                                <span>{{ entry.emoji }}</span><b>{{ entry.name }}</b><small>{{ entry.accuracy }}% · {{ entry.attempts }} kali latihan</small><strong>Ulangi →</strong>
                            </button>
                            <p v-if="!reviewTopics.length" class="insight-empty">Belum ada topik yang perlu diulang. Teruskan eksplorasi!</p>
                        </section>
                    </div>
                    <div class="dashboard-columns">
                        <section class="panel topic-panel">
                            <div class="panel-heading"><div><p>PERJALANAN BELAJAR</p><h2>Capaian per pulau</h2></div><span class="panel-emoji">🗺️</span></div>
                            <div class="subject-progress-list">
                                <div v-for="entry in topicProgress" :key="`${entry.subject}-${entry.topic}`" class="topic-progress-row">
                                    <span class="topic-progress-emoji">{{ entry.emoji }}</span>
                                    <div class="topic-progress-main"><div class="topic-progress-name"><b>{{ entry.name }}</b><small>{{ entry.subjectName }}</small></div><div class="progress-meter"><span :style="{ width: `${entry.accuracy}%`, background: subjects[entry.subject]?.color }"></span></div></div>
                                    <div class="topic-score"><b>{{ entry.attempts ? `${entry.accuracy}%` : '—' }}</b><small>{{ entry.attempts ? `${entry.bestStars} ★ terbaik` : 'Belum dicoba' }}</small></div>
                                </div>
                            </div>
                        </section>
                        <aside class="dashboard-side">
                            <section class="panel badges-panel">
                                <div class="panel-heading"><div><p>KOLEKSI PENCAPAIAN</p><h2>Lencana bintang</h2></div><span class="panel-emoji">🏅</span></div>
                                <div class="badge-grid">
                                    <div class="badge-item" :class="{ earned: stats.challengeCount >= 1 }"><span>🌱</span><b>Langkah pertama</b><small>{{ stats.challengeCount >= 1 ? 'Didapat!' : 'Selesaikan 1 tantangan' }}</small></div>
                                    <div class="badge-item" :class="{ earned: stats.islandCount >= 3 }"><span>🧭</span><b>Penjelajah pulau</b><small>{{ stats.islandCount >= 3 ? 'Didapat!' : 'Jelajahi 3 pulau' }}</small></div>
                                    <div class="badge-item" :class="{ earned: stats.accuracy >= 85 && stats.questionCount > 0 }"><span>🎯</span><b>Bidikan jitu</b><small>{{ stats.accuracy >= 85 && stats.questionCount > 0 ? 'Didapat!' : 'Ketepatan 85%' }}</small></div>
                                    <div class="badge-item" :class="{ earned: stats.stars >= 10 }"><span>🌟</span><b>Kolektor bintang</b><small>{{ stats.stars >= 10 ? 'Didapat!' : 'Kumpulkan 10 bintang' }}</small></div>
                                </div>
                            </section>
                            <section class="panel recent-panel">
                                <div class="panel-heading"><div><p>JEJAK TERAKHIR</p><h2>Petualangan terbaru</h2></div><span class="panel-emoji">📖</span></div>
                                <div v-if="recentAttempts.length" class="recent-list">
                                    <div v-for="(attempt, index) in recentAttempts" :key="index" class="recent-row"><span class="recent-dot">{{ subjects[topicProgress.find((item) => item.name === attempt.topic)?.subject]?.emoji || '✨' }}</span><div><b>{{ attempt.topic }}</b><small>{{ attempt.subject }} · {{ attempt.date }} · ⏱ {{ attempt.durationSeconds == null ? 'waktu belum tercatat' : formatDuration(attempt.durationSeconds) }}</small></div><strong>{{ attempt.score }}%</strong></div>
                                </div>
                                <div v-else class="empty-recent"><span>🐚</span><p>Belum ada jejak. Pilih tantangan pertama di peta!</p><button @click="view = 'map'">Jelajahi peta →</button></div>
                            </section>
                        </aside>
                    </div>
                </template>
            </section>

            <section v-if="view === 'profiles'" class="dashboard-page"><h1>Profil keluarga</h1></section>

            <nav class="bottom-nav" aria-label="Navigasi utama">
                <button class="nav-item" :class="{ active: view === 'learning' || view === 'lesson' }" @click="goLearning"><span>📚</span><small>Belajar</small></button>
                <button class="nav-item" :class="{ active: view === 'quran-learning' || view === 'quran-review' }" @click="openQuranLearning"><span>📿</span><small>Qur’an</small></button>
                <button class="nav-item" :class="{ active: view === 'map' || view === 'challenge' }" @click="goMap"><span>🗺️</span><small>Peta</small></button>
                <button class="nav-item" :class="{ active: view === 'dashboard' }" @click="goDashboard"><span>🏆</span><small>Capaian</small></button>
                <button class="nav-item" @click="playSound('menu'); showQuestionForm = true"><span>✏️</span><small>Soal</small></button>
            </nav>
        </template>

        <div v-if="showAudioSettings && parent" class="modal-backdrop" @click.self="showAudioSettings = false">
            <section class="child-modal audio-settings-modal">
                <button class="modal-close" aria-label="Tutup pengaturan audio" @click="showAudioSettings = false">×</button>
                <div class="modal-illustration">🎵</div>
                <p class="eyebrow">PENGATURAN ORANG TUA</p>
                <h2>Pilih suasana suara</h2>
                <p class="modal-copy">Ganti gaya efek tombol dan musik latar untuk petualangan belajar.</p>
                <label class="audio-theme-label">Tema suara
                    <select v-model="soundTheme" class="audio-theme-select" @change="saveSoundTheme">
                        <option v-for="theme in soundThemeOptions" :key="theme.id" :value="theme.id">{{ theme.label }}</option>
                    </select>
                </label>
                <button class="learning-secondary-button audio-preview-button" @click="playSound('complete', true)">Dengarkan contoh tema</button>
                <small class="audio-settings-note">Pilihan ini tersimpan di browser dan perangkat ini. Gunakan tombol Suara dan Musik untuk menyalakan atau mematikannya.</small>
            </section>
        </div>

        <div v-if="showQuestionForm && parent" class="modal-backdrop" @click.self="showQuestionForm = false">
            <section class="child-modal question-modal">
                <button class="modal-close" aria-label="Tutup" @click="showQuestionForm = false">×</button>
                <div class="modal-illustration">✏️</div>
                <p class="eyebrow">KUIS KELUARGA</p>
                <h2>Buat soal sendiri</h2>
                <p class="modal-copy">Soal ini akan masuk ke tantangan pulau yang dipilih, bersama soal latihan lainnya.</p>
                <form class="child-form" @submit.prevent="createParentQuestion">
                    <label>Wilayah
                        <select v-model="questionForm.topic">
                            <option v-for="region in topics" :key="region.slug" :value="region.slug">{{ region.emoji }} {{ region.name }}</option>
                        </select>
                    </label>
                    <label>Pulau
                        <select v-model="questionForm.level">
                            <option v-for="level in (subjects[subjectSlug]?.topics[questionForm.topic]?.island_count || 1)" :key="level" :value="level">Pulau {{ level }}</option>
                        </select>
                    </label>
                    <label>Pertanyaan<textarea v-model="questionForm.prompt" maxlength="500" rows="3" placeholder="Tuliskan pertanyaannya..." required></textarea></label>
                    <p v-if="questionForm.errors.prompt" class="field-error">{{ questionForm.errors.prompt }}</p>
                    <fieldset class="manual-options">
                        <legend>Pilihan jawaban <small>(pilih lingkaran untuk jawaban benar)</small></legend>
                        <label v-for="(option, index) in questionForm.options" :key="index" class="manual-option">
                            <input v-model="correctOptionIndex" type="radio" name="correct-option" :value="index">
                            <span>{{ ['A', 'B', 'C', 'D'][index] }}</span>
                            <input v-model="questionForm.options[index]" :aria-label="`Pilihan ${['A', 'B', 'C', 'D'][index]}`" maxlength="100" :placeholder="`Pilihan ${['A', 'B', 'C', 'D'][index]}`" required>
                        </label>
                    </fieldset>
                    <p v-if="questionForm.errors.options || questionForm.errors.answer" class="field-error">{{ questionForm.errors.options || questionForm.errors.answer }}</p>
                    <button class="primary-button full-button" :disabled="questionForm.processing">{{ questionForm.processing ? 'Menyimpan...' : 'Simpan soal' }} <span>→</span></button>
                </form>
            </section>
        </div>

        <div v-if="showChildForm && parent" class="modal-backdrop" @click.self="showChildForm = false">
            <section class="child-modal">
                <button class="modal-close" aria-label="Tutup" @click="showChildForm = false">×</button>
                <div class="modal-illustration">🪸</div>
                <p class="eyebrow">ANGGOTA PETUALANG BARU</p>
                <h2>Buat profil anak</h2>
                <p class="modal-copy">Gunakan nama panggilan saja. Profil ini hanya terlihat oleh keluarga.</p>
                <form class="child-form" @submit.prevent="createChild">
                    <label>Nama panggilan<input v-model="childForm.nickname" placeholder="Contoh: Nara" maxlength="40" required></label>
                    <label>Pilih avatar</label>
                    <div class="avatar-picker"><button v-for="avatar in avatarOptions" :key="avatar" type="button" :class="{ picked: childForm.avatar === avatar }" @click="childForm.avatar = avatar">{{ avatar }}</button></div>
                    <div class="form-two-col"><label>Kelas<select v-model="childForm.grade"><option v-for="grade in [1,2,3,4,5,6]" :key="grade" :value="grade">Kelas {{ grade }}</option></select></label><label>PIN anak<input v-model="childForm.pin" inputmode="numeric" maxlength="4" placeholder="4 angka" pattern="[0-9]{4}" required></label></div>
                    <p v-if="childForm.errors.nickname || childForm.errors.pin || childForm.errors.avatar" class="field-error">{{ childForm.errors.nickname || childForm.errors.pin || childForm.errors.avatar }}</p>
                    <button class="primary-button full-button" :disabled="childForm.processing">{{ childForm.processing ? 'Menyimpan...' : 'Simpan profil anak' }} <span>→</span></button>
                </form>
            </section>
        </div>

        <div v-if="showResult && lastResult" class="modal-backdrop" @click.self="showResult = false">
            <section class="result-modal">
                <button class="modal-close" aria-label="Tutup" @click="showResult = false">×</button>
                <div class="result-confetti">🎉</div>
                <p class="eyebrow">TANTANGAN SELESAI</p>
                <h2>Hebat sekali, {{ childName }}!</h2>
                <p class="result-topic">{{ lastResult.topic }}</p>
                <div class="result-stars">{{ '★'.repeat(lastResult.stars) }}<span>{{ '★'.repeat(3 - lastResult.stars) }}</span></div>
                <div class="result-score"><strong>{{ lastResult.score }}%</strong><span>{{ lastResult.correct }} dari {{ lastResult.total }} jawaban benar</span></div>
                <div class="result-session-time"><span>⏱️ Waktu pengerjaan</span><strong>{{ formatDuration(lastResult.durationSeconds) }}</strong></div>
                <p class="result-message">{{ lastResult.score >= 85 ? 'Kamu sudah menguasai materi ini!' : lastResult.score >= 60 ? 'Sedikit lagi, terus semangat belajar!' : 'Yuk coba lagi, kamu pasti bisa!' }}</p>
                <button class="primary-button full-button" @click="showResult = false">Lanjut jelajahi peta <span>→</span></button>
            </section>
        </div>
    </main>
</template>
