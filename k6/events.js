import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
    vus: 100,
    duration: '30s',
    summaryTrendStats: ['med', 'p(95)', 'max'],
};

export default function () {
    const response = http.get('http://nginx/events');

    check(response, {
        'responde 200': (r) => r.status === 200,
    });

    sleep(1);
}
