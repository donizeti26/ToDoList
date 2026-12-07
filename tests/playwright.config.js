const { defineConfig } = require('@playwright/test');

module.exports = defineConfig({
  testDir: './e2e',

  timeout: 30000,

  use: {
    baseURL: 'http://nginx',
    headless: true,

    screenshot: 'only-on-failure',
    trace: 'retain-on-failure',
  },

  reporter: 'list',
});