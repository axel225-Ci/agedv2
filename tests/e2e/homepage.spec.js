import { test, expect } from '@playwright/test';

test.describe('Page d’accueil AGED', () => {

    test('la page d’accueil se charge correctement', async ({ page }) => {
        await page.goto('/');

        const heroTitle = page.locator('#hero-title');

        await expect(heroTitle).toBeVisible();
        await expect(heroTitle).toHaveText('Excellence Académique à Domicile');
    });

});