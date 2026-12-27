import http from 'k6/http';

// 50 visitantes abren la página a la vez, una sola vez cada uno
export const options = {
    vus: 50,
    iterations: 50,
    summaryTrendStats: ['med', 'max'],
};

export default function () {
    http.get('http://nginx/events/popular');
}
