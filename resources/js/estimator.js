import Alpine from 'alpinejs';

const yesNo = [
    { value: 'yes', label: 'Yes' },
    { value: 'no', label: 'No' },
];

// Prices are in rupees. The starting price and weeks of each service come from the admin panel.
const pages = [
    { value: '1-5', label: '1 - 5 Pages', add: 0, weeks: 0 },
    { value: '5-10', label: '5 - 10 Pages', add: 10000, weeks: 1 },
    { value: '10-20', label: '10 - 20 Pages', add: 25000, weeks: 2 },
    { value: '20+', label: '20+ Pages', add: 50000, weeks: 4 },
];

const complexity = [
    { value: 'basic', label: 'Basic', text: 'Standard features, simple data', price: 1, weeks: 1 },
    { value: 'medium', label: 'Medium', text: 'Some custom logic, third-party services', price: 1.3, weeks: 1.2 },
    { value: 'advanced', label: 'Advanced', text: 'Complex rules, large amounts of data', price: 1.8, weeks: 1.5 },
];

const timeline = [
    { value: 'flexible', label: 'Flexible', text: 'Lower cost', price: 0.9 },
    { value: 'normal', label: 'Normal', text: 'Standard cost', price: 1 },
    { value: 'urgent', label: 'Urgent', text: 'Higher cost', price: 1.5 },
];

// Extra features: price and weeks when the answer is yes.
const extras = { auth: 15000, admin: 20000, payments: 15000 };

const rupees = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 });
const toThousand = (value) => Math.round(value / 1000) * 1000;

Alpine.data('estimator', (services, selected) => ({
    step: 0,
    done: false,
    answers: { service: selected, pages: null, auth: null, admin: null, payments: null, complexity: null, timeline: null },
    min: 0,
    max: 0,
    weeks: '',

    steps: [
        { key: 'service', title: 'Which service do you need?', lead: 'Project Type', options: services },
        { key: 'pages', title: 'Roughly how many pages or screens?', lead: 'Pages Needed', options: pages },
        { key: 'auth', title: 'Do users need to register and log in?', lead: 'User Auth Needed', options: yesNo },
        { key: 'admin', title: 'Do you need an admin dashboard to manage data?', lead: 'Admin Dashboard', options: yesNo },
        { key: 'payments', title: 'Will you accept payments online?', lead: 'Payment Gateway', options: yesNo },
        { key: 'complexity', title: 'How complex is the project?', lead: 'Complexity', options: complexity },
        { key: 'timeline', title: 'When do you need it?', lead: 'Timeline', options: timeline },
    ],

    get current() {
        return this.steps[this.step];
    },

    get service() {
        return this.answer('service');
    },

    get range() {
        return `${rupees.format(this.min)} - ${rupees.format(this.max)}`;
    },

    get nextLabel() {
        if (this.step === 0 && this.service?.quoteUrl) {
            return 'Get a Quote';
        }

        return this.step === this.steps.length - 1 ? 'Calculate Estimate' : 'Next';
    },

    get message() {
        const lines = this.steps.map((step) => `${step.lead}: ${this.answer(step.key)?.label ?? 'N/A'}`);

        return ['--- ESTIMATOR RESULTS ---', ...lines, '', 'I would like to discuss my project in more detail.'].join('\n');
    },

    answer(key) {
        return this.steps.find((step) => step.key === key).options.find((option) => option.value === this.answers[key]);
    },

    next() {
        if (!this.answers[this.current.key]) {
            return;
        }

        if (this.service.quoteUrl) {
            window.location.assign(this.service.quoteUrl);
            return;
        }

        if (this.step < this.steps.length - 1) {
            this.step++;
        } else {
            this.calculate();
        }

        this.focusHeading();
    },

    back() {
        this.step = Math.max(0, this.step - 1);
        this.focusHeading();
    },

    restart() {
        this.done = false;
        this.step = 0;
        this.focusHeading();
    },

    calculate() {
        let price = this.service.basePrice + this.answer('pages').add;
        let weeks = this.service.weeks + this.answer('pages').weeks;

        for (const [key, add] of Object.entries(extras)) {
            if (this.answers[key] === 'yes') {
                price += add;
                weeks += 1;
            }
        }

        price *= this.answer('complexity').price * this.answer('timeline').price;
        weeks *= this.answer('complexity').weeks;

        // A range of 15% around the price and 20% around the time.
        this.min = toThousand(price * 0.85);
        this.max = toThousand(price * 1.15);
        this.weeks = `${Math.max(1, Math.floor(weeks * 0.8))} - ${Math.ceil(weeks * 1.2)} Weeks`;
        this.done = true;
    },

    // Keyboard and screen reader users continue at the new question.
    // Alpine shows hidden elements in a timeout, so the focus has to wait for it.
    focusHeading() {
        this.$nextTick(() => setTimeout(() => this.$refs[this.done ? 'result' : 'question'].focus()));
    },
}));
