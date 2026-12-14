/**
 * Bloque "Clúster (Nivel)" para el editor de bloques.
 * Escrito en JavaScript plano (sin compilación) usando las librerías globales de WordPress.
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var useState = wp.element.useState;
	var __ = wp.i18n.__;
	var useSelect = wp.data.useSelect;
	var be = wp.blockEditor;
	var c = wp.components;
	var ServerSideRender = wp.serverSideRender;

	var ID_RE = /\(#(\d+)\)$/;

	function label( record ) {
		var t = record.title && record.title.rendered !== undefined ? record.title.rendered : record.name;
		t = ( t || __( '(sin título)', 'nivel' ) ).replace( /<[^>]+>/g, '' );
		var div = document.createElement( 'div' );
		div.innerHTML = t;
		return ( div.textContent || t ) + ' (#' + record.id + ')';
	}

	/**
	 * Convierte las fichas del campo en IDs. Si alguien escribe parte del nombre
	 * y pulsa Enter, se busca la coincidencia en la lista de sugerencias.
	 */
	function idsFromTokens( tokens, suggestions ) {
		var out = [];
		tokens.forEach( function ( tk ) {
			var v = typeof tk === 'string' ? tk : tk.value;
			var m = ID_RE.exec( v );
			if ( ! m && suggestions ) {
				var needle = v.toLowerCase().trim();
				var hit = suggestions.filter( function ( s ) { return s.toLowerCase().indexOf( needle ) === 0; } )[ 0 ] ||
					suggestions.filter( function ( s ) { return s.toLowerCase().indexOf( needle ) !== -1; } )[ 0 ];
				m = hit ? ID_RE.exec( hit ) : null;
			}
			if ( m && out.indexOf( parseInt( m[ 1 ], 10 ) ) === -1 ) {
				out.push( parseInt( m[ 1 ], 10 ) );
			}
		} );
		return out;
	}

	/** Selector de términos (categorías o etiquetas). */
	function TermPicker( props ) {
		var taxonomy = props.taxonomy;
		var terms = useSelect( function ( select ) {
			return select( 'core' ).getEntityRecords( 'taxonomy', taxonomy, { per_page: 100, orderby: 'count', order: 'desc', _fields: 'id,name' } );
		}, [ taxonomy ] );

		if ( ! terms ) {
			return el( c.Spinner );
		}

		var byId = {};
		terms.forEach( function ( t ) { byId[ t.id ] = label( t ); } );

		return el( c.FormTokenField, {
			label: props.label,
			value: props.value.map( function ( id ) { return byId[ id ] || '(#' + id + ')'; } ),
			suggestions: terms.map( label ),
			__experimentalExpandOnFocus: true,
			__experimentalShowHowTo: false,
			__next40pxDefaultSize: true,
			__nextHasNoMarginBottom: true,
			onChange: function ( tokens ) { props.onChange( idsFromTokens( tokens, terms.map( label ) ) ); }
		} );
	}

	/** Selector manual de entradas y páginas con buscador. */
	function PostPicker( props ) {
		var st = useState( '' );
		var search = st[ 0 ];
		var setSearch = st[ 1 ];

		var data = useSelect( function ( select ) {
			var core = select( 'core' );
			var q = { per_page: 20, _fields: 'id,title', status: 'publish' };
			if ( search ) { q.search = search; }
			var sel = props.value.length ? { include: props.value, per_page: 100, _fields: 'id,title' } : null;
			return {
				posts: core.getEntityRecords( 'postType', 'post', q ) || [],
				pages: core.getEntityRecords( 'postType', 'page', q ) || [],
				selPosts: sel ? core.getEntityRecords( 'postType', 'post', sel ) || [] : [],
				selPages: sel ? core.getEntityRecords( 'postType', 'page', sel ) || [] : []
			};
		}, [ search, props.value.join( ',' ) ] );

		var byId = {};
		data.selPosts.concat( data.selPages ).forEach( function ( r ) { byId[ r.id ] = label( r ); } );
		var suggestions = data.posts.concat( data.pages ).map( label );

		return el( Fragment, null,
			el( c.FormTokenField, {
				label: props.label,
				value: props.value.map( function ( id ) { return byId[ id ] || '(#' + id + ')'; } ),
				suggestions: suggestions,
				onInputChange: setSearch,
				maxSuggestions: 40,
				__experimentalExpandOnFocus: true,
				__experimentalShowHowTo: false,
				__next40pxDefaultSize: true,
				__nextHasNoMarginBottom: true,
				onChange: function ( tokens ) { props.onChange( idsFromTokens( tokens, suggestions ) ); }
			} ),
			el( 'p', { className: 'components-base-control__help', style: { marginTop: '8px' } },
				__( 'Escribe para buscar. El orden en que las añades es el orden en que se muestran.', 'nivel' ) )
		);
	}

	function Edit( props ) {
		var a = props.attributes;
		var set = props.setAttributes;
		var blockProps = be.useBlockProps( { className: 'nivel-cluster-editor' } );

		var sourceOptions = [
			{ label: __( 'Por categoría', 'nivel' ), value: 'category' },
			{ label: __( 'Por etiqueta', 'nivel' ), value: 'tag' },
			{ label: __( 'Selección manual', 'nivel' ), value: 'manual' },
			{ label: __( 'Últimas entradas', 'nivel' ), value: 'latest' },
			{ label: __( 'Páginas hijas de esta página', 'nivel' ), value: 'children' }
		];

		var inspector = el( be.InspectorControls, null,
			el( c.PanelBody, { title: __( 'Contenido del clúster', 'nivel' ), initialOpen: true },
				el( c.TextControl, {
					label: __( 'Título (opcional)', 'nivel' ),
					value: a.title,
					onChange: function ( v ) { set( { title: v } ); },
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true
				} ),
				el( 'div', { style: { height: '16px' } } ),
				el( c.SelectControl, {
					label: __( 'Nivel del título', 'nivel' ),
					value: a.titleLevel,
					options: [
						{ label: 'H2', value: 'h2' },
						{ label: 'H3', value: 'h3' },
						{ label: 'H4', value: 'h4' },
						{ label: __( 'Párrafo', 'nivel' ), value: 'p' }
					],
					onChange: function ( v ) { set( { titleLevel: v } ); },
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true
				} ),
				el( 'div', { style: { height: '16px' } } ),
				el( c.SelectControl, {
					label: __( 'Origen de las entradas', 'nivel' ),
					value: a.source,
					options: sourceOptions,
					onChange: function ( v ) { set( { source: v } ); },
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true
				} ),
				el( 'div', { style: { height: '16px' } } ),
				a.source === 'category' && el( TermPicker, {
					taxonomy: 'category',
					label: __( 'Categorías', 'nivel' ),
					value: a.categories,
					onChange: function ( v ) { set( { categories: v } ); }
				} ),
				a.source === 'tag' && el( TermPicker, {
					taxonomy: 'post_tag',
					label: __( 'Etiquetas', 'nivel' ),
					value: a.tags,
					onChange: function ( v ) { set( { tags: v } ); }
				} ),
				a.source === 'manual' && el( PostPicker, {
					label: __( 'Entradas y páginas', 'nivel' ),
					value: a.posts,
					onChange: function ( v ) { set( { posts: v } ); }
				} ),
				a.source !== 'manual' && el( Fragment, null,
					el( 'div', { style: { height: '16px' } } ),
					el( c.RangeControl, {
						label: __( 'Número de entradas', 'nivel' ),
						value: a.number,
						min: 1,
						max: 24,
						onChange: function ( v ) { set( { number: v } ); },
						__next40pxDefaultSize: true,
						__nextHasNoMarginBottom: true
					} ),
					el( c.SelectControl, {
						label: __( 'Ordenar por', 'nivel' ),
						value: a.orderby + '/' + a.order,
						options: [
							{ label: __( 'Más recientes', 'nivel' ), value: 'date/DESC' },
							{ label: __( 'Más antiguas', 'nivel' ), value: 'date/ASC' },
							{ label: __( 'Actualizadas recientemente', 'nivel' ), value: 'modified/DESC' },
							{ label: __( 'Título A → Z', 'nivel' ), value: 'title/ASC' },
							{ label: __( 'Título Z → A', 'nivel' ), value: 'title/DESC' },
							{ label: __( 'Orden del menú (páginas)', 'nivel' ), value: 'menu_order/ASC' },
							{ label: __( 'Más comentadas', 'nivel' ), value: 'comment_count/DESC' },
							{ label: __( 'Aleatorio', 'nivel' ), value: 'rand/DESC' }
						],
						onChange: function ( v ) {
							var p = v.split( '/' );
							set( { orderby: p[ 0 ], order: p[ 1 ] } );
						},
						__next40pxDefaultSize: true,
						__nextHasNoMarginBottom: true
					} )
				)
			),
			el( c.PanelBody, { title: __( 'Apariencia', 'nivel' ), initialOpen: true },
				el( c.SelectControl, {
					label: __( 'Estilo', 'nivel' ),
					value: a.layout,
					options: [
						{ label: __( 'Cuadrícula de tarjetas', 'nivel' ), value: 'grid' },
						{ label: __( 'Lista compacta', 'nivel' ), value: 'list' }
					],
					onChange: function ( v ) { set( { layout: v } ); },
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true
				} ),
				el( 'div', { style: { height: '16px' } } ),
				a.layout === 'grid' && el( c.RangeControl, {
					label: __( 'Columnas', 'nivel' ),
					value: a.columns,
					min: 1,
					max: 4,
					onChange: function ( v ) { set( { columns: v } ); },
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true
				} ),
				el( c.ToggleControl, {
					label: __( 'Mostrar imagen destacada', 'nivel' ),
					checked: a.showImage,
					onChange: function ( v ) { set( { showImage: v } ); },
					__nextHasNoMarginBottom: true
				} ),
				el( 'div', { style: { height: '12px' } } ),
				el( c.ToggleControl, {
					label: __( 'Mostrar extracto', 'nivel' ),
					checked: a.showExcerpt,
					onChange: function ( v ) { set( { showExcerpt: v } ); },
					__nextHasNoMarginBottom: true
				} ),
				el( 'div', { style: { height: '12px' } } ),
				a.source !== 'manual' && el( c.ToggleControl, {
					label: __( 'Excluir la entrada actual', 'nivel' ),
					checked: a.excludeCurrent,
					onChange: function ( v ) { set( { excludeCurrent: v } ); },
					__nextHasNoMarginBottom: true
				} )
			)
		);

		var toolbar = el( be.BlockControls, null,
			el( c.ToolbarGroup, null,
				el( c.ToolbarButton, {
					icon: 'grid-view',
					label: __( 'Cuadrícula', 'nivel' ),
					isPressed: a.layout === 'grid',
					onClick: function () { set( { layout: 'grid' } ); }
				} ),
				el( c.ToolbarButton, {
					icon: 'list-view',
					label: __( 'Lista', 'nivel' ),
					isPressed: a.layout === 'list',
					onClick: function () { set( { layout: 'list' } ); }
				} )
			)
		);

		return el( 'div', blockProps,
			inspector,
			toolbar,
			el( c.Disabled, null,
				el( ServerSideRender, {
					block: 'nivel/cluster',
					attributes: a,
					skipBlockSupportAttributes: true,
					LoadingResponsePlaceholder: function () {
						return el( 'div', { className: 'nivel-cluster-notice' }, el( c.Spinner ), ' ', __( 'Cargando clúster…', 'nivel' ) );
					},
					EmptyResponsePlaceholder: function () {
						return el( 'div', { className: 'nivel-cluster-notice' }, __( 'No hay entradas que coincidan con este clúster.', 'nivel' ) );
					}
				} )
			)
		);
	}

	wp.blocks.registerBlockType( 'nivel/cluster', {
		edit: Edit,
		save: function () { return null; }
	} );
} )( window.wp );
