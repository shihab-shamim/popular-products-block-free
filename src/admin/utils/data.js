

	const slug = 'popular-products-block';

	export const dashboardInfo = (info) => {
		const { version, adminUrl, deleteDataOnUninstall, uninstallNonce } = info;

		return {
		name: `Popular Products Block`,
		displayName: `Popular Products Block  for WooCommerce – Show Most Viewed or Sold Products`,
		description:
		"Popular Products Block for WooCommerce is a block plugin by which you can showcase the most popular WooCommerce product in block Widgets, or anywhere in the block editor area.",
		slug,
		version,
		displayOurPlugins: true,
		media: {
		logo: `https://ps.w.org/${slug}/assets/icon-128x128.png`,
		banner: `https://ps.w.org/${slug}/assets/banner-772x250.png`,
		thumbnail: `https://ps.w.org/popular-products-block/assets/icon-128x128.png?rev=2767670`,
		},
		pages: {
		org: `https://wordpress.org/plugins/${slug}/`,
		docs: `https://bplugins.com/docs/${slug}/`,
		pricing: `https://bplugins.com/products/${slug}/pricing`,
		},
		freemius: {
		product_id: 23435,
		plan_id: 39275,
		public_key: "pk_58c4b78f3e4cb20be9934c9f248a4",
		},
		adminUrl,
		deleteDataOnUninstall,
		uninstallNonce,
	};
	}

	export const welcomeInfo = (adminUrl = "") => ({
		// Hero card keyword chips
		keywords: ["Popular Products", "Shortcode", "WooCommerce"],
		keywordsLabel: "Features",

		// Getting Started tabbed steps
		gettingStarted: {
			tabs: [
				{
					key: "gutenberg",
					label: "Gutenberg",
					steps: [
						{
							num: 1,
							title: "Add the Block",
							body: "Open the block editor. Click <strong>+</strong> or type <strong>/Popular Products</strong>.",
							link: { url: `${adminUrl}post-new.php`, label: "Open Editor" },
						},
						{
							num: 2,
							title: "Pick a Layout",
							body: "Choose a layout — <strong>Grid</strong>, <strong>Masonry</strong>, <strong>Slider</strong>, or <strong>Ticker</strong>.",
						},
						{
							num: 3,
							title: "Configure Products",
							body: "Set the number of products, ordering, and the elements you want to display.",
						},
						{
							num: 4,
							title: "Style & Publish",
							body: "Adjust colors, typography, spacing, and card styling, then publish.",
						},
					],
				},
				{
					key: "shortcode",
					label: "Shortcode",
					steps: [
						{
							num: 1,
							title: "Create a Popular Products Block",
							body: "Go to <strong>Popular Products -> Add New</strong> in your admin menu.",
							link: { url: `${adminUrl}post-new.php?post_type=wppb`, label: "Add New" },
						},
						{
							num: 2,
							title: "Build & Publish",
							body: "Configure the layout and product options, then <strong>Publish</strong> the post.",
						},
						{
							num: 3,
							title: "Copy the Shortcode",
							body: "Go to <strong>Popular Products -> ShortCodes</strong> to find and copy the shortcode (e.g. <code>[wppb id=\"123\"]</code>).",
							link: { url: `${adminUrl}edit.php?post_type=wppb`, label: "All ShortCodes" },
						},
						{
							num: 4,
							title: "Paste & Display",
							body: "Paste the shortcode into any post, page, widget, or page builder layout.",
						},
					],
				},
				{
					key: "elementor",
					label: "Elementor",
					steps: [
						{
							num: 1,
							title: "Create a Popular Products Block",
							body: "Go to <strong>Popular Products -> Add New</strong> to build and publish a block, then copy its shortcode.",
							link: { url: `${adminUrl}post-new.php?post_type=wppb`, label: "Add New" },
						},
						{
							num: 2,
							title: "Edit with Elementor",
							body: "Open any post or page in the <strong>Elementor</strong> editor.",
						},
						{
							num: 3,
							title: "Add Shortcode Widget",
							body: "Search for the <strong>Shortcode</strong> widget in the Elementor elements panel and drag it into your layout.",
						},
						{
							num: 4,
							title: "Paste Shortcode",
							body: "Paste your shortcode (e.g., <code>[wppb id=\"123\"]</code>) into the widget input field and save your changes.",
						},
					],
				},
				{
					key: "php",
					label: "PHP",
					steps: [
						{
							num: 1,
							title: "Get the ID",
							body: "Go to <strong>Popular Products -> ShortCodes</strong> and note the <strong>ID</strong> of the block you want to embed.",
							link: { url: `${adminUrl}edit.php?post_type=wppb`, label: "All ShortCodes" },
						},
						{
							num: 2,
							title: "Copy PHP Function",
							body: "Copy the WordPress <code>do_shortcode</code> function: <pre><code>&lt;?php echo do_shortcode('[wppb id=\"YOUR_ID\"]'); ?&gt;</code></pre>",
						},
						{
							num: 3,
							title: "Insert in Template",
							body: "Open your theme or template files (e.g., <code>single.php</code>, <code>page.php</code>) in an editor.",
						},
						{
							num: 4,
							title: "Replace ID & Save",
							body: "Paste the code into your PHP file and replace <code>YOUR_ID</code> with the actual ID of your block.",
						},
					],
				},
			],
		},

		// Changelogs — each list item starts with <strong>Type:</strong> for badges
		changelogs: [
				{
				version: "2.0.",
				type: "update",
				list: [
					
					"<strong>Update:</strong> Added a modern and intuitive dashboard layout.",
				],
			},
			{
				version: "2.0.0",
				type: "update",
				list: [
					
					"<strong>New:</strong> 2+ ready-to-use product templates.",
				],
			},
		],
		changelogsLimit: 6,
		changelogsReadMoreLabel: "View More Changelogs",

		// Pro upsell bullets (free users only)
		proFeatures: [
			"Free + Pro Features: The Pro version includes everything that’s available in the free version.",
			"Universal Shortcodes: Compatible with all page builders.",
			"Templates: Includes 2+ ready-to-use templates.",
			"Element Visibility Control: Show or hide any product element as needed.",
			"Price & Discount Control: Manage product prices and discount tags easily.",
			"Color & Typography Settings: Customize colors and typography for all elements.",
			"Product Card Styling: Control background, padding, and shadow options.",
			"Image Customization: Adjust image width, height, and object-fit settings.",
			"Section Styling: Customize section padding, margin, and background.",
			"Review Count Display: Show review counts with styling options.",
			"Average Rating Display: Control rating colors and typography.",
			"Responsive Design: Fully responsive and mobile-friendly layout.",
			"Beginner-Friendly: Easy to use and simple to customize.",
		],
	});

	export const demoInfo = {
	demos: [


				{
					title: 'Default',
					type: 'iframe',
					url: 'https://bblockswp.com/demo/default-recent-products/'
				},
				{
					title: 'Theme-1',
					type: 'iframe',
					url: 'https://bblockswp.com/demo/theme-1-recent-products/'
				},
					{
					title: 'Theme-2',
					type: 'iframe',
					url: 'https://bblockswp.com/demo/theme-2-recent-products/'
				}



	]
}
	export const pricingInfo = {
	logo: `https://ps.w.org/${slug}/assets/icon-128x128.png`, // Optional
	pluginId: 23435,
	planId: 39275,
	licenses: [1, 3, null],
	button: {
		label: "Buy Now ➜",
	},
	featured: {
		selected: 3, // choose from licenses item
	},
	};
