/**
 * The Panel part of the `open` option of list and picker fields: with
 * `open: drawer`, the field opens its pages and files in the drawers of
 * the Model Drawer plugin instead of navigating to their view. With
 * `open: dialog`, it opens its pages in the dialogs of the Model Dialog
 * plugin. The tags of a page picker in a table have the same option.
 *
 * The `buttons` field needs no Panel part, its buttons get Kirby's own
 * `drawer` and `dialog` options on the server.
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
	 * Whether a click keeps what the browser does with it,
	 * such as opening a link in a new tab
	 */
	const isNativeClick = (event) =>
		event.button !== 0 ||
		event.altKey ||
		event.ctrlKey ||
		event.metaKey ||
		event.shiftKey;

	/**
	 * Opens a path in a drawer or dialog. The component has the mode
	 * in `opens` and the options in `dialogOptions` and `drawerOptions`.
	 */
	const opensPaths = {
		inject: {
			// the drawer around the component
			modelDrawer: {
				default: null
			}
		},
		computed: {
			/**
			 * Only the options that differ from the defaults
			 */
			drawerQuery() {
				const { size, expand } = this.drawerOptions ?? {};
				const query = {};

				if (size && size !== "large") {
					query.size = size;
				}

				if (expand === false) {
					query.expand = false;
				}

				return query;
			}
		},
		methods: {
			openPath(path, event) {
				event?.preventDefault();
				event?.stopPropagation();

				return this.opens === "dialog"
					? this.openDialog(path)
					: this.openDrawer(path);
			},
			/**
			 * The button “Open” of the dialog leads to the whole page. From
			 * a drawer, it takes the place of that drawer, so that related
			 * pages do not pile up.
			 */
			openDialog(path) {
				if (this.modelDrawer?.returnTo(`/${path}`)) {
					return;
				}

				return this.$panel.dialog.open(`${path}/edit`, {
					query: this.dialogOptions?.expand === false ? { expand: false } : {},
					on: {
						expand: () => {
							this.$panel.dialog.close();

							return this.modelDrawer
								? this.modelDrawer.replace(`/${path}`, this.drawerQuery)
								: this.openDrawer(path);
						}
					}
				});
			},
			openDrawer(path) {
				return this.$helper.isComponent("k-page-drawer")
					? this.$panel.drawer.open(path, { query: this.drawerQuery })
					: this.$go(path);
			}
		}
	};

	/**
	 * Opens the entries of a list or picker field in a drawer or dialog
	 *
	 * @param {(field: object) => Array<{ id: string, link?: string }>} entries
	 * Returns the entries the field shows
	 */
	const opensModels = (entries) => ({
		mixins: [opensPaths],
		props: {
			dialog: Object,
			drawer: Object
		},
		computed: {
			dialogOptions() {
				return this.dialog;
			},
			drawerOptions() {
				return this.drawer;
			},
			opens() {
				// not a prop, as it would replace the method `open`
				// of the picker fields, which opens their dialog
				return this.$attrs.open ?? "view";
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
					this.opens === "view" ||
					this.isSelecting === true ||
					isNativeClick(event)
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

				// links to an entry of this field open it in place,
				// all other links keep their native behaviour
				const link = target.closest("a[href]");

				if (link) {
					const path = drawerPath(this.$panel, link.href);

					if (path && models.some((entry) => this.entryPath(entry) === path)) {
						this.openPath(path, event);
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
					this.openPath(path, event);
				}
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

				if (this.opens !== "drawer") {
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

	/**
	 * A picker loads its entries once. After one was saved in a drawer
	 * or dialog, its title and its link may have changed.
	 */
	const refreshesEntries = {
		mounted() {
			this.$events.on("model.update", this.onEntryUpdate);
		},
		unmounted() {
			this.$events.off("model.update", this.onEntryUpdate);
		},
		methods: {
			async onEntryUpdate({ path } = {}) {
				// only drawers and dialogs name the model they have saved
				if (!path || this.opens === "view" || this.value.length === 0) {
					return;
				}

				const entries = await this.$panel.api.get(
					this.endpoints.field + "/items",
					{ items: this.value },
					{ silent: true }
				);

				this.selected = this.selected.map(
					(entry) => entries.find((item) => this.isItem(item, entry)) ?? entry
				);
			}
		}
	};

	/**
	 * The tags of pages in a table keep the entries they have
	 * loaded, also when the list loads its rows again
	 */
	const refreshesTags = {
		mounted() {
			this.$events.on("model.update", this.onTagUpdate);
		},
		unmounted() {
			this.$events.off("model.update", this.onTagUpdate);
		},
		methods: {
			async onTagUpdate({ path } = {}) {
				const ids = this.tags.map((tag) => tag.id);

				if (!path || ids.length === 0) {
					return;
				}

				const entries = await this.load(ids);

				this.tags = this.tags.map((tag) => {
					const entry = entries[ids.indexOf(tag.id)];

					return entry ? { ...entry, id: tag.id } : tag;
				});
			}
		}
	};

	/**
	 * Opens the pages that a column shows as tags. Kirby knows their links,
	 * but only shows the text. The column has the options of a field:
	 * `open: dialog` or `open: drawer`, `dialog` and `drawer`.
	 */
	const opensTags = {
		mixins: [opensPaths],
		computed: {
			dialogOptions() {
				return this.column?.dialog;
			},
			drawerOptions() {
				const { drawer } = this.column ?? {};

				return typeof drawer === "string" ? { size: drawer } : drawer;
			},
			opens() {
				const { open } = this.column ?? {};
				const component = {
					dialog: "k-page-edit-dialog",
					drawer: "k-page-drawer"
				}[open];

				return component && this.$helper.isComponent(component) ? open : "view";
			}
		},
		template: `
			<component
				:is="opens === 'view' ? 'k-tags-field-preview' : 'k-open-tags'"
				:class="['k-models-field-preview', $options.class, $attrs.class]"
				:removable="removable"
				:style="$attrs.style"
				:value="tags"
				@open="onTagClick"
				@remove="$emit('remove', $event)"
			/>
		`,
		methods: {
			onTagClick(event) {
				const link = event.target.closest("a[href]");
				const path = link && drawerPath(this.$panel, link.href);

				if (path && isNativeClick(event) === false) {
					this.openPath(path, event);
				}
			}
		}
	};

	/**
	 * Kirby's tags of a table cell, with a link instead of plain text
	 */
	const openTags = {
		extends: "k-tags-field-preview",
		emits: ["open", "remove"],
		template: `
			<k-collapsible
				:class="['k-tags-field-preview', 'k-tags', $attrs.class]"
				:style="$attrs.style"
				element="ul"
				@click.capture="$emit('open', $event)"
			>
				<template #default="{ offset }">
					<li v-for="tag in visible(offset)" :key="tag.id">
						<k-tag
							:element="tag.link ? null : 'div'"
							:image="tag.image"
							:link="tag.link"
							:text="tag.text"
							:theme="tag.theme ?? 'light'"
						/>
					</li>
				</template>
				<template v-if="tags.length > 1" #fallback="{ offset }">
					<li class="k-tags-field-preview-more">
						<k-tag
							:text="'+' + (tags.length - visible(offset).length)"
							element="div"
							theme="light"
						/>
					</li>
				</template>
			</k-collapsible>
		`
	};

	/**
	 * Marks the image of an entry while its model has unsaved changes. The
	 * drawer tells when they begin and end, so nothing has to be loaded. After
	 * a load, the option `class` of the image in the blueprint does the same.
	 *
	 * @param {(field: object) => Array<{ image?: object, link?: string }>} entries
	 * Returns the entries the component shows
	 */
	const marksChanges = (entries) => ({
		mounted() {
			this.$events.on("model.changes", this.onModelChanges);
		},
		unmounted() {
			this.$events.off("model.changes", this.onModelChanges);
		},
		methods: {
			onModelChanges({ path, hasChanges }) {
				for (const entry of entries(this) ?? []) {
					if (
						entry.image &&
						entry.link &&
						`/${drawerPath(this.$panel, this.$url(entry.link))}` === path
					) {
						entry.image = {
							...entry.image,
							class: hasChanges ? "has-changes" : null
						};
					}
				}
			}
		}
	});

	const listEntries = (field) => field.state?.models;
	const pickerEntries = (field) => field.selected;
	const tagEntries = (preview) => preview.tags;

	window.panel.plugin("grommasdietz/blueprint-open", {
		components: {
			"k-open-tags": openTags,
			"k-pagelist-field": {
				extends: "k-pagelist-field",
				mixins: [
					opensModels(listEntries),
					marksChanges(listEntries),
					createsInDrawer
				]
			},
			"k-filelist-field": {
				extends: "k-filelist-field",
				mixins: [opensModels(listEntries), marksChanges(listEntries)]
			},
			"k-pagepicker-field": {
				extends: "k-pagepicker-field",
				mixins: [
					opensModels(pickerEntries),
					marksChanges(pickerEntries),
					refreshesEntries
				]
			},
			"k-filepicker-field": {
				extends: "k-filepicker-field",
				mixins: [
					opensModels(pickerEntries),
					marksChanges(pickerEntries),
					refreshesEntries
				]
			},
			"k-pagepicker-field-preview": {
				extends: "k-pagepicker-field-preview",
				mixins: [opensTags, marksChanges(tagEntries), refreshesTags]
			}
		}
	});
})();
