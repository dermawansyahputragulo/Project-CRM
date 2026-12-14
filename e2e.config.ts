import type { E2EConfig } from 'e2e';
import { web } from '@e2e-dev/web';

export default {
  tests: 'tests/e2e/**/*.e2e.ts',
  workers: 1,
  targets: [
    {
      engine: web(),
      app: {
        url: 'http://localhost:8080',
      },
    },
  ],
  credentials: {
    member: {
      username: 'wyzz_moriarty',
      password: () => process.env.E2E_MEMBER_PASSWORD ?? 'wyzz133',
    },
  },
} satisfies E2EConfig;
