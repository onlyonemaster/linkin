module.exports = {
  apps: [
    {
      name: 'kreading',
      script: 'npm',
      args: 'start',
      cwd: '/var/www/webapp/kreading',
      instances: 1,
      exec_mode: 'fork',
      autorestart: true,
      watch: false,
      max_memory_restart: '1G',
      env: {
        NODE_ENV: 'production',
        PORT: 3007,
        NEXT_PUBLIC_SITE_URL: 'https://krcc.kiam.kr',
        NEXT_PUBLIC_SITE_NAME: '국민AI역량진흥문화원'
      },
      error_file: '/var/www/webapp/kreading/logs/error.log',
      out_file: '/var/www/webapp/kreading/logs/out.log',
      log_date_format: 'YYYY-MM-DD HH:mm:ss Z',
      merge_logs: true
    }
  ]
};
