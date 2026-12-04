import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  stages: [
    { duration: '15s', target: 20 }, // Montée en charge : 0 à 20 utilisateurs virtuels en 15s
    { duration: '1m',  target: 20 }, // Maintien de charge : 20 VUs pendant 1 minute
    { duration: '15s', target: 0  }, // Descente : retour à 0 VU en 15s
  ],
  thresholds: {
    'http_req_duration': ['p(95)<500'], // 95% des requêtes doivent répondre en moins de 500ms
  },
};

export default function () {
  // Coordonnées GPS aléatoires simulant différentes positions dans Abidjan
  // Centre approximatif : Latitude 5.33, Longitude -4.02
  const lat = (5.33 + (Math.random() - 0.5) * 0.1).toFixed(6);
  const lng = (-4.02 + (Math.random() - 0.5) * 0.1).toFixed(6);

  const url = 'https://host.docker.internal:8000/api/benchmark/haversine?lat=' + lat + '&lng=' + lng;

  const res = http.get(url);

  check(res, {
    'status is 200': (r) => r.status === 200,
    'has valid json': (r) => {
      try {
        const body = JSON.parse(r.body);
        return body.success === true;
      } catch (e) {
        return false;
      }
    },
  });

  sleep(0.1);
}
