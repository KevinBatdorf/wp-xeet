import type { Page } from '@playwright/test';
import { expect, test } from '@wordpress/e2e-test-utils-playwright';

declare global {
	interface Window {
		wp: {
			apiFetch: (options: { path: string }) => Promise<{
				content: { raw: string };
			}>;
			blocks: {
				parse: (
					content: string,
				) => { name: string; attributes: Record<string, unknown> }[];
			};
		};
	}
}

// Reads the saved post back the way the editor will parse it.
const savedTweetBlocks = (page: Page, id: number) =>
	page.evaluate(async (id) => {
		const post = await window.wp.apiFetch({
			path: `/wp/v2/posts/${id}?context=edit`,
		});
		return window.wp.blocks
			.parse(post.content.raw)
			.filter((block) => block.name === 'kevinbatdorf/xeet-wp')
			.map((block) => block.attributes);
	}, id);

test.beforeEach(async ({ requestUtils }) => {
	await requestUtils.login();
});

test("A Contributor can't store script in tweet data", async ({
	admin,
	page,
}) => {
	await admin.visitAdminPage('post.php', 'post=9001&action=edit');
	const blocks = await savedTweetBlocks(page, 9001);
	expect(JSON.stringify(blocks)).not.toContain('onerror');
});

test("A Contributor's tweet text is saved unchanged", async ({
	admin,
	page,
}) => {
	await admin.visitAdminPage('post.php', 'post=9002&action=edit');
	const [block] = await savedTweetBlocks(page, 9002);
	expect(block).toMatchObject({
		xeetId: '20',
		xeetData: { entities: [{ text: 'just setting up my twttr &amp; more' }] },
	});
});
