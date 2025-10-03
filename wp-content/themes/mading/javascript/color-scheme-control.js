/* global colorScheme, Color */
/**
 * Add a listener to the Color Scheme control to update other color controls to new values/defaults.
 * Also trigger an update of the Color Scheme CSS when a color is changed.
 */

( function( api ) {
	var cssTemplate = wp.template( 'mading-color-scheme' ),
		colorSchemeKeys = [
			'background_color',
			'mading_color1',
			'mading_color2',
			'mading_color3',
			'mading_color4',
			'mading_color5',
			'mading_color6',
			'mading_color7',
			'mading_color8',
			'mading_color9',
			'mading_color10',
			'mading_color11',
			'mading_color12',
			'mading_color13',
			'mading_color14',
			'mading_color15',
			'mading_color16',
			'mading_color17',
			'mading_color18',
			'mading_color19',
			'mading_color20',
			'mading_color21',
			'mading_color22',
			'mading_color23',
			'mading_color22',
			'mading_color31',
			'mading_color32',
			'mading_color33',
			'mading_color34',
			'mading_color35',
			'mading_color36',
			'mading_color37',
			'mading_color38',
			'mading_color39',
			'mading_color40',
			'mading_color41',
			'mading_color42',
			'mading_color43',
			'mading_color44',
			'mading_color45',
			'mading_color46',
			'mading_color47',
			'mading_color48',
			'mading_color49',
			'mading_color50',
			'mading_color51',
			'mading_color52',
			'mading_color53',
			'mading_color54',
			'mading_color55',
			'mading_color56',
			'mading_color57',
			'mading_color58',
			'mading_color59',
			'mading_color60',
			'mading_color61',
			'mading_color62',
			'mading_color63',
			'mading_color64',
			'mading_color65',
			'mading_color66',
			'mading_color67',
			'mading_color68',
			'mading_color69',
			'mading_color70',
			'mading_color71',
			'mading_color72',
			'mading_color73',
			'mading_color74',
			'mading_color75',
			'mading_color76',
			'mading_color77',
			'mading_color78',
			'mading_color79',
			'mading_color80',
			'mading_color81',
			'mading_color82',
			'mading_color83',
			'mading_color84',
			'mading_color85',
			'mading_color86',
			'mading_color87',
			'mading_color88',
			'mading_color89',
			'mading_color90',
			'mading_color91',
			'mading_color92',
			'mading_color93',
			'mading_color94',
			'mading_color95',
			'mading_color96',
			'mading_color97',
			'mading_color98',
			'mading_color99',
			'mading_color100',
			'mading_color101',
			'mading_color102',
			'mading_color103',
			'mading_color104',
			'mading_color105',
			'mading_color106',
			'mading_color107',
			'mading_color108',
			'mading_color109',
			'mading_color110',
			'mading_color111',
			'mading_color112',
			'mading_color113',
			'mading_color114',
			'mading_color115',
			'mading_color116',
		],
		colorSettings = [
			'background_color',
			'mading_color1',
			'mading_color2',
			'mading_color3',
			'mading_color4',
			'mading_color5',
			'mading_color6',
			'mading_color7',
			'mading_color8',
			'mading_color9',
			'mading_color10',
			'mading_color11',
			'mading_color12',
			'mading_color13',
			'mading_color14',
			'mading_color15',
			'mading_color16',
			'mading_color17',
			'mading_color18',
			'mading_color19',
			'mading_color20',
			'mading_color21',
			'mading_color22',
			'mading_color23',
			'mading_color24',
			'mading_color25',
			'mading_color26',
			'mading_color27',
			'mading_color28',
			'mading_color29',
			'mading_color30',
			'mading_color31',
			'mading_color32',
			'mading_color33',
			'mading_color34',
			'mading_color35',
			'mading_color36',
			'mading_color37',
			'mading_color38',
			'mading_color39',
			'mading_color40',
			'mading_color41',
			'mading_color42',
			'mading_color43',
			'mading_color44',
			'mading_color45',
			'mading_color46',
			'mading_color47',
			'mading_color48',
			'mading_color49',
			'mading_color50',
			'mading_color51',
			'mading_color52',
			'mading_color53',
			'mading_color54',
			'mading_color55',
			'mading_color56',
			'mading_color57',
			'mading_color58',
			'mading_color59',
			'mading_color60',
			'mading_color61',
			'mading_color62',
			'mading_color63',
			'mading_color64',
			'mading_color65',
			'mading_color66',
			'mading_color67',
			'mading_color68',
			'mading_color69',
			'mading_color70',
			'mading_color71',
			'mading_color72',
			'mading_color73',
			'mading_color74',
			'mading_color75',
			'mading_color76',
			'mading_color77',
			'mading_color78',
			'mading_color79',
			'mading_color80',
			'mading_color81',
			'mading_color82',
			'mading_color83',
			'mading_color84',
			'mading_color85',
			'mading_color86',
			'mading_color87',
			'mading_color88',
			'mading_color89',
			'mading_color90',
			'mading_color91',
			'mading_color92',
			'mading_color93',
			'mading_color94',
			'mading_color95',
			'mading_color96',
			'mading_color97',
			'mading_color98',
			'mading_color99',
			'mading_color100',
			'mading_color101',
			'mading_color102',
			'mading_color103',
			'mading_color104',
			'mading_color105',
			'mading_color106',
			'mading_color107',
			'mading_color108',
			'mading_color109',
			'mading_color110',
			'mading_color111',
			'mading_color112',
			'mading_color113',
			'mading_color114',
			'mading_color115',
			'mading_color116',
		];

	api.controlConstructor.select = api.Control.extend( {
		ready: function() {
			if ( 'color_scheme' === this.id ) {
				this.setting.bind( 'change', function( value ) {
					var colors = colorScheme[value].colors;

					// Update Background Color.
					var color = colors[0];
					api( 'background_color' ).set( color );
					api.control( 'background_color' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );

					// Update Page Background Color.
					color = colors[1];
					api( 'mading_color1' ).set( color );
					api.control( 'mading_color1' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );

					// Update Link Color.
					color = colors[2];
					api( 'mading_color2' ).set( color );
					api.control( 'mading_color2' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );

					// Update Main Text Color.
					color = colors[3];
					api( 'mading_color3' ).set( color );
					api.control( 'mading_color3' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );

					// Update Secondary Text Color.
					color = colors[4];
					api( 'mading_color4' ).set( color );
					api.control( 'mading_color4' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					
					color = colors[5];
					api( 'mading_color5' ).set( color );
					api.control( 'mading_color5' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[6];
					api( 'mading_color6' ).set( color );
					api.control( 'mading_color6' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
						
					color = colors[7];
					api( 'mading_color7' ).set( color );
					api.control( 'mading_color7' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[8];
					api( 'mading_color8' ).set( color );
					api.control( 'mading_color8' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
						
					color = colors[9];
					api( 'mading_color9' ).set( color );
					api.control( 'mading_color9' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[10];
					api( 'mading_color10' ).set( color );
					api.control( 'mading_color10' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[11];
					api( 'mading_color11' ).set( color );
					api.control( 'mading_color11' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[12];
					api( 'mading_color12' ).set( color );
					api.control( 'mading_color12' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[13];
					api( 'mading_color13' ).set( color );
					api.control( 'mading_color13' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[14];
					api( 'mading_color14' ).set( color );
					api.control( 'mading_color14' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[15];
					api( 'mading_color15' ).set( color );
					api.control( 'mading_color15' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[16];
					api( 'mading_color16' ).set( color );
					api.control( 'mading_color16' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[17];
					api( 'mading_color17' ).set( color );
					api.control( 'mading_color17' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[18];
					api( 'mading_color18' ).set( color );
					api.control( 'mading_color18' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[19];
					api( 'mading_color19' ).set( color );
					api.control( 'mading_color19' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[20];
					api( 'mading_color20' ).set( color );
					api.control( 'mading_color20' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[21];
					api( 'mading_color21' ).set( color );
					api.control( 'mading_color21' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[22];
					api( 'mading_color22' ).set( color );
					api.control( 'mading_color22' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[23];
					api( 'mading_color23' ).set( color );
					api.control( 'mading_color23' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[24];
					api( 'mading_color24' ).set( color );
					api.control( 'mading_color24' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[25];
					api( 'mading_color25' ).set( color );
					api.control( 'mading_color25' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[26];
					api( 'mading_color26' ).set( color );
					api.control( 'mading_color26' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[27];
					api( 'mading_color27' ).set( color );
					api.control( 'mading_color27' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[28];
					api( 'mading_color28' ).set( color );
					api.control( 'mading_color28' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[29];
					api( 'mading_color29' ).set( color );
					api.control( 'mading_color29' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[30];
					api( 'mading_color30' ).set( color );
					api.control( 'mading_color30' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[31];
					api( 'mading_color31' ).set( color );
					api.control( 'mading_color31' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[32];
					api( 'mading_color32' ).set( color );
					api.control( 'mading_color32' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[33];
					api( 'mading_color33' ).set( color );
					api.control( 'mading_color33' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[34];
					api( 'mading_color34' ).set( color );
					api.control( 'mading_color34' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[35];
					api( 'mading_color35' ).set( color );
					api.control( 'mading_color35' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[36];
					api( 'mading_color36' ).set( color );
					api.control( 'mading_color36' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[37];
					api( 'mading_color37' ).set( color );
					api.control( 'mading_color37' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[38];
					api( 'mading_color38' ).set( color );
					api.control( 'mading_color38' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[39];
					api( 'mading_color39' ).set( color );
					api.control( 'mading_color39' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[40];
					api( 'mading_color40' ).set( color );
					api.control( 'mading_color40' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[41];
					api( 'mading_color41' ).set( color );
					api.control( 'mading_color41' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[42];
					api( 'mading_color42' ).set( color );
					api.control( 'mading_color42' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[43];
					api( 'mading_color43' ).set( color );
					api.control( 'mading_color43' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[44];
					api( 'mading_color44' ).set( color );
					api.control( 'mading_color44' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[45];
					api( 'mading_color45' ).set( color );
					api.control( 'mading_color45' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[46];
					api( 'mading_color46' ).set( color );
					api.control( 'mading_color46' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[47];
					api( 'mading_color47' ).set( color );
					api.control( 'mading_color47' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[48];
					api( 'mading_color48' ).set( color );
					api.control( 'mading_color48' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[49];
					api( 'mading_color49' ).set( color );
					api.control( 'mading_color49' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[50];
					api( 'mading_color50' ).set( color );
					api.control( 'mading_color50' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[51];
					api( 'mading_color51' ).set( color );
					api.control( 'mading_color51' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[52];
					api( 'mading_color52' ).set( color );
					api.control( 'mading_color52' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[53];
					api( 'mading_color53' ).set( color );
					api.control( 'mading_color53' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[54];
					api( 'mading_color54' ).set( color );
					api.control( 'mading_color54' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[55];
					api( 'mading_color55' ).set( color );
					api.control( 'mading_color55' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[56];
					api( 'mading_color56' ).set( color );
					api.control( 'mading_color56' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[57];
					api( 'mading_color57' ).set( color );
					api.control( 'mading_color57' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[58];
					api( 'mading_color58' ).set( color );
					api.control( 'mading_color58' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[59];
					api( 'mading_color59' ).set( color );
					api.control( 'mading_color59' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[60];
					api( 'mading_color60' ).set( color );
					api.control( 'mading_color60' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[61];
					api( 'mading_color61' ).set( color );
					api.control( 'mading_color61' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[62];
					api( 'mading_color62' ).set( color );
					api.control( 'mading_color62' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[63];
					api( 'mading_color63' ).set( color );
					api.control( 'mading_color63' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[64];
					api( 'mading_color64' ).set( color );
					api.control( 'mading_color64' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[65];
					api( 'mading_color65' ).set( color );
					api.control( 'mading_color65' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[66];
					api( 'mading_color66' ).set( color );
					api.control( 'mading_color66' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[67];
					api( 'mading_color67' ).set( color );
					api.control( 'mading_color67' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[68];
					api( 'mading_color68' ).set( color );
					api.control( 'mading_color68' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[69];
					api( 'mading_color69' ).set( color );
					api.control( 'mading_color69' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[70];
					api( 'mading_color70' ).set( color );
					api.control( 'mading_color70' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[71];
					api( 'mading_color71' ).set( color );
					api.control( 'mading_color71' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[72];
					api( 'mading_color72' ).set( color );
					api.control( 'mading_color72' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[73];
					api( 'mading_color73' ).set( color );
					api.control( 'mading_color73' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[74];
					api( 'mading_color74' ).set( color );
					api.control( 'mading_color74' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[75];
					api( 'mading_color75' ).set( color );
					api.control( 'mading_color75' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
                    color = colors[76];
					api( 'mading_color76' ).set( color );
					api.control( 'mading_color76' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
                    color = colors[77];
					api( 'mading_color77' ).set( color );
					api.control( 'mading_color77' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[78];
					api( 'mading_color78' ).set( color );
					api.control( 'mading_color78' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[79];
					api( 'mading_color79' ).set( color );
					api.control( 'mading_color79' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[80];
					api( 'mading_color80' ).set( color );
					api.control( 'mading_color80' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[81];
					api( 'mading_color81' ).set( color );
					api.control( 'mading_color81' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[82];
					api( 'mading_color82' ).set( color );
					api.control( 'mading_color82' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[83];
					api( 'mading_color83' ).set( color );
					api.control( 'mading_color83' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[84];
					api( 'mading_color84' ).set( color );
					api.control( 'mading_color84' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[85];
					api( 'mading_color85' ).set( color );
					api.control( 'mading_color85' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[86];
					api( 'mading_color86' ).set( color );
					api.control( 'mading_color86' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[87];
					api( 'mading_color87' ).set( color );
					api.control( 'mading_color87' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[88];
					api( 'mading_color88' ).set( color );
					api.control( 'mading_color88' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
                    color = colors[89];
					api( 'mading_color89' ).set( color );
					api.control( 'mading_color89' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
                    color = colors[90];
					api( 'mading_color90' ).set( color );
					api.control( 'mading_color90' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[91];
					api( 'mading_color91' ).set( color );
					api.control( 'mading_color91' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[92];
					api( 'mading_color92' ).set( color );
					api.control( 'mading_color92' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[93];
					api( 'mading_color93' ).set( color );
					api.control( 'mading_color93' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[94];
					api( 'mading_color94' ).set( color );
					api.control( 'mading_color94' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[95];
					api( 'mading_color95' ).set( color );
					api.control( 'mading_color95' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[96];
					api( 'mading_color96' ).set( color );
					api.control( 'mading_color96' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[97];
					api( 'mading_color97' ).set( color );
					api.control( 'mading_color97' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[98];
					api( 'mading_color98' ).set( color );
					api.control( 'mading_color98' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[99];
					api( 'mading_color99' ).set( color );
					api.control( 'mading_color99' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[100];
					api( 'mading_color100' ).set( color );
					api.control( 'mading_color100' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[101];
					api( 'mading_color101' ).set( color );
					api.control( 'mading_color101' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[102];
					api( 'mading_color102' ).set( color );
					api.control( 'mading_color102' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[103];
					api( 'mading_color103' ).set( color );
					api.control( 'mading_color103' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[104];
					api( 'mading_color104' ).set( color );
					api.control( 'mading_color104' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[105];
					api( 'mading_color105' ).set( color );
					api.control( 'mading_color105' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
                    color = colors[106];
					api( 'mading_color106' ).set( color );
					api.control( 'mading_color106' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
                    color = colors[107];
					api( 'mading_color107' ).set( color );
					api.control( 'mading_color107' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[108];
					api( 'mading_color108' ).set( color );
					api.control( 'mading_color108' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[109];
					api( 'mading_color109' ).set( color );
					api.control( 'mading_color109' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[110];
					api( 'mading_color110' ).set( color );
					api.control( 'mading_color110' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[111];
					api( 'mading_color111' ).set( color );
					api.control( 'mading_color111' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[112];
					api( 'mading_color112' ).set( color );
					api.control( 'mading_color112' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[113];
					api( 'mading_color113' ).set( color );
					api.control( 'mading_color113' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[114];
					api( 'mading_color114' ).set( color );
					api.control( 'mading_color114' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
					color = colors[115];
					api( 'mading_color115' ).set( color );
					api.control( 'mading_color115' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
                    color = colors[116];
					api( 'mading_color116' ).set( color );
					api.control( 'mading_color116' ).container.find( '.color-picker-hex' )
						.data( 'data-default-color', color )
						.wpColorPicker( 'defaultColor', color );
				} );
			}
		}
	} );

	// Generate the CSS for the current Color Scheme.
	function updateCSS() {
		var scheme = api( 'color_scheme' )(),
			css,
			colors = _.object( colorSchemeKeys, colorScheme[ scheme ].colors );

		// Merge in color scheme overrides.
		_.each( colorSettings, function( setting ) {
			colors[ setting ] = api( setting )();
		} );
		
		css = cssTemplate( colors );

		api.previewer.send( 'update-color-scheme-css', css );
	}

	// Update the CSS whenever a color setting is changed.
	_.each( colorSettings, function( setting ) {
		api( setting, function( setting ) {
			setting.bind( updateCSS );
		} );
	} );
} )( wp.customize );
