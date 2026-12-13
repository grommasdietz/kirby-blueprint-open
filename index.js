/**
 * The Panel part of the `open` option of list and picker fields: with
 * `open: drawer`, the field opens its pages and files in the drawers of
 * the Model Drawer plugin instead of navigating to their view.
 *
 * The `buttons` field needs no Panel part, its buttons get Kirby's own
 * `drawer` option on the server.
 */
(() => {
	/**
	 * Panel paths that have a drawer: pages, page files and site files
	 */
	const MODEL_PATH = /^(pages\/[^/]+(\/files\/[^/]+)?|site\/files\/[^/]+)$/;

	/**
	 * Interactive parts of an entry that keep their own behaviour
	 */
	const CONTROLS = [
		"a",
		"button",
		"input",
		"label",
		"select",
		"textarea",
		"[role='button']",
		".k-item-options",
		".k-sort-handle"
	].join(",");

	/**
	 * Returns the drawer path for the URL of a page or file view,
	 * e.g. `pages/office+clients+acme`, or `null` for every other URL.
	 * The drawers have the paths of the views.
	 */
	const drawerPath = (panel, url) => {
		try {
			const { pathname } = new URL(url, document.baseURI);
			const base = new URL(`${panel.urls.panel}/`, document.baseURI).pathname;

			if (pathname.startsWith(base) === false) {
				return null;
			}

			const path = pathname.slice(base.length).replace(/\/+$/, "");

			return MODEL_PATH.test(path) ? path : null;
		} catch {
			return null;
		}
	};

	/**
	 * Opens the entries of a list or picker field in a drawer
	 *
	 * @param {(field: object) => Array<{ id: string, link?: string }>} entries
	 * Returns the entries the field shows
	 */
	const opensModels = (entries) => ({
		props: {
			drawer: Object,
			open: {
				type: String,
				default: "view"
			}
		},
		computed: {
			opensInDrawer() {
				return this.open === "drawer";
			}
		},
		mounted() {
			// capture clicks before links and entries handle them
			this.$el?.addEventListener?.("click", this.onOpenClick, true);
		},
		beforeUnmount() {
			this.$el?.removeEventListener?.("click", this.onOpenClick, true);
		},
		methods: {
			entryPath(entry) {
				return entry?.link ? drawerPath(this.$panel, this.$url(entry.link)) : null;
			},
			onOpenClick(event) {
				if (
					this.opensInDrawer === false ||
					this.isSelecting === true ||
					event.button !== 0 ||
					event.altKey ||
					event.ctrlKey ||
					event.metaKey ||
					event.shiftKey
				) {
					return;
				}

				const target =
					event.target instanceof Element
						? event.target
						: event.target?.parentElement;

				if (!target) {
					return;
				}

				const models = entries(this) ?? [];

				// links to an entry of this field open its drawer,
				// all other links keep their native behaviour
				const link = target.closest("a[href]");

				if (link) {
					const path = drawerPath(this.$panel, link.href);

					if (path && models.some((entry) => this.entryPath(entry) === path)) {
						this.openDrawer(path, event);
					}

					return;
				}

				// in list and card layouts, the whole entry opens
				if (this.layout === "table" || target.closest(CONTROLS)) {
					return;
				}

				const id = target.closest(".k-item[data-id]")?.dataset.id;
				const path = this.entryPath(models.find((entry) => entry.id === id));

				if (path) {
					this.openDrawer(path, event);
				}
			},
			openDrawer(path, event) {
				event?.preventDefault();
				event?.stopPropagation();

				// only the options that differ from the defaults
				const { size, expand } = this.drawer ?? {};
				const query = {};

				if (size && size !== "large") {
					query.size = size;
				}

				if (expand === false) {
					query.expand = false;
				}

				return this.$panel.drawer.open(path, { query });
			}
		}
	});

	/**
	 * Keeps the native create dialog of a page list,
	 * but opens the new page in a drawer instead of its view
	 */
	const createsInDrawer = {
		methods: {
			onAdd() {
				if (this.canAdd !== true) {
					return;
				}

				const path = this.endpoints.field + "/create";

				if (this.opensInDrawer === false) {
					return this.$panel.dialog.open(path);
				}

				return this.$panel.dialog.open(path, {
					on: {
						success: (response) => this.onCreate(response)
					}
				});
			},
			async onCreate(response = {}) {
				// the native success handler without the redirect
				this.$panel.dialog.close();
				await this.$panel.act({ ...response, redirect: null, reload: false });
				this.$panel.events.emit("success", response);

				if (response.created) {
					const id = String(response.created)
						.split("/")
						.map(encodeURIComponent)
						.join("+");

					await this.openDrawer(`pages/${id}`);
				}
			}
		}
	};

	const listEntries = (field) => field.state?.models;
	const pickerEntries = (field) => field.selected;

	window.panel.plugin("grommasdietz/open", {
		components: {
			"k-pagelist-field": {
				extends: "k-pagelist-field",
				mixins: [opensModels(listEntries), createsInDrawer]
			},
			"k-filelist-field": {
				extends: "k-filelist-field",
				mixins: [opensModels(listEntries)]
			},
			"k-pagepicker-field": {
				extends: "k-pagepicker-field",
				mixins: [opensModels(pickerEntries)]
			},
			"k-filepicker-field": {
				extends: "k-filepicker-field",
				mixins: [opensModels(pickerEntries)]
			}
		}
	});
})();
