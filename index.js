{let e=/^(pages\/[^/]+(\/files\/[^/]+)?|site\/files\/[^/]+)$/,t=(t,n)=>{try{let{pathname:r}=new URL(n,document.baseURI),i=new URL(`${t.urls.panel}/`,document.baseURI).pathname;if(r.startsWith(i)===!1)return null;let a=r.slice(i.length).replace(/\/+$/,``);return e.test(a)?a:null}catch{return null}},n=e=>e.button!==0||e.altKey||e.ctrlKey||e.metaKey||e.shiftKey,r={inject:{modelDrawer:{default:null}},computed:{drawerQuery(){let{size:e,expand:t}=this.drawerOptions??{},n={};return e&&e!==`large`&&(n.size=e),t===!1&&(n.expand=!1),n}},methods:{openPath(e,t){return t?.preventDefault(),t?.stopPropagation(),this.opens===`dialog`?this.openDialog(e):this.openDrawer(e)},openDialog(e){if(!this.modelDrawer?.returnTo(`/${e}`))return this.$panel.dialog.open(`${e}/edit`,{query:this.dialogOptions?.expand===!1?{expand:!1}:{},on:{expand:()=>(this.$panel.dialog.close(),this.modelDrawer?this.modelDrawer.replace(`/${e}`,this.drawerQuery):this.openDrawer(e))}})},openDrawer(e){return this.$helper.isComponent(`k-page-drawer`)?this.$panel.drawer.open(e,{query:this.drawerQuery}):this.$go(e)}}},i=e=>({mixins:[r],props:{dialog:Object,drawer:Object},computed:{dialogOptions(){return this.dialog},drawerOptions(){return this.drawer},opens(){return this.$attrs.open??`view`}},mounted(){this.$el?.addEventListener?.(`click`,this.onOpenClick,!0)},beforeUnmount(){this.$el?.removeEventListener?.(`click`,this.onOpenClick,!0)},methods:{entryPath(e){return e?.link?t(this.$panel,this.$url(e.link)):null},onOpenClick(r){if(this.opens===`view`||this.isSelecting===!0||n(r))return;let i=r.target instanceof Element?r.target:r.target?.parentElement;if(!i)return;let a=e(this)??[],o=i.closest(`a[href]`);if(o){let e=t(this.$panel,o.href);e&&a.some(t=>this.entryPath(t)===e)&&this.openPath(e,r);return}if(this.layout===`table`||i.closest(`a,button,input,label,select,textarea,[role='button'],.k-item-options,.k-sort-handle`))return;let s=i.closest(`.k-item[data-id]`)?.dataset.id,c=this.entryPath(a.find(e=>e.id===s));c&&this.openPath(c,r)}}}),a={methods:{onAdd(){if(this.canAdd!==!0)return;let e=this.endpoints.field+`/create`;return this.opens===`drawer`?this.$panel.dialog.open(e,{on:{success:e=>this.onCreate(e)}}):this.$panel.dialog.open(e)},async onCreate(e={}){if(this.$panel.dialog.close(),await this.$panel.act({...e,redirect:null,reload:!1}),this.$panel.events.emit(`success`,e),e.created){let t=String(e.created).split(`/`).map(encodeURIComponent).join(`+`);await this.openDrawer(`pages/${t}`)}}}},o={mounted(){this.$events.on(`model.update`,this.onEntryUpdate)},unmounted(){this.$events.off(`model.update`,this.onEntryUpdate)},methods:{async onEntryUpdate({path:e}={}){if(!e||this.opens===`view`||this.value.length===0)return;let t=await this.$panel.api.get(this.endpoints.field+`/items`,{items:this.value},{silent:!0});this.selected=this.selected.map(e=>t.find(t=>this.isItem(t,e))??e)}}},s={mounted(){this.$events.on(`model.update`,this.onTagUpdate)},unmounted(){this.$events.off(`model.update`,this.onTagUpdate)},methods:{async onTagUpdate({path:e}={}){let t=this.tags.map(e=>e.id);if(!e||t.length===0)return;let n=await this.load(t);this.tags=this.tags.map(e=>{let r=n[t.indexOf(e.id)];return r?{...r,id:e.id}:e})}}},c={mixins:[r],computed:{dialogOptions(){return this.column?.dialog},drawerOptions(){let{drawer:e}=this.column??{};return typeof e==`string`?{size:e}:e},opens(){let{open:e}=this.column??{},t={dialog:`k-page-edit-dialog`,drawer:`k-page-drawer`}[e];return t&&this.$helper.isComponent(t)?e:`view`}},template:`
			<component
				:is="opens === 'view' ? 'k-tags-field-preview' : 'k-open-tags'"
				:class="['k-models-field-preview', $options.class, $attrs.class]"
				:removable="removable"
				:style="$attrs.style"
				:value="tags"
				@open="onTagClick"
				@remove="$emit('remove', $event)"
			/>
		`,methods:{onTagClick(e){let r=e.target.closest(`a[href]`),i=r&&t(this.$panel,r.href);i&&n(e)===!1&&this.openPath(i,e)}}},l={extends:`k-tags-field-preview`,emits:[`open`,`remove`],template:`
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
		`},u=e=>({mounted(){this.$events.on(`model.changes`,this.onModelChanges)},unmounted(){this.$events.off(`model.changes`,this.onModelChanges)},methods:{onModelChanges({path:n,hasChanges:r}){for(let i of e(this)??[])i.image&&i.link&&`/${t(this.$panel,this.$url(i.link))}`===n&&(i.image={...i.image,class:r?`has-changes`:null})}}}),d=e=>e.state?.models,f=e=>e.selected;window.panel.plugin(`grommasdietz/blueprint-open`,{components:{"k-open-tags":l,"k-pagelist-field":{extends:`k-pagelist-field`,mixins:[i(d),u(d),a]},"k-filelist-field":{extends:`k-filelist-field`,mixins:[i(d),u(d)]},"k-pagepicker-field":{extends:`k-pagepicker-field`,mixins:[i(f),u(f),o]},"k-filepicker-field":{extends:`k-filepicker-field`,mixins:[i(f),u(f),o]},"k-pagepicker-field-preview":{extends:`k-pagepicker-field-preview`,mixins:[c,u(e=>e.tags),s]}}})}