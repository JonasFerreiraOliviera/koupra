( function ( blocks, element, blockEditor, components ) {
    var el = element.createElement;
    var TextControl = components.TextControl;
    var TextareaControl = components.TextareaControl;
    var useBlockProps = blockEditor.useBlockProps;

    function renderColumn( attributes, setAttributes, titleKey, titleLabel, itemsKey, itemsLabel, accentColor ) {
        return el(
            'div',
            {
                style: {
                    flex: 1,
                    border: '1px solid ' + accentColor,
                    borderRadius: '8px',
                    padding: '12px'
                }
            },
            el( TextControl, {
                label: titleLabel,
                value: attributes[ titleKey ],
                onChange: function ( value ) {
                    var next = {};
                    next[ titleKey ] = value;
                    setAttributes( next );
                }
            } ),
            el( TextareaControl, {
                label: itemsLabel,
                help: 'Um item por linha',
                value: attributes[ itemsKey ],
                onChange: function ( value ) {
                    var next = {};
                    next[ itemsKey ] = value;
                    setAttributes( next );
                }
            } )
        );
    }

    blocks.registerBlockType( 'koupra/pros-cons', {
        edit: function ( props ) {
            var attributes = props.attributes;
            var setAttributes = props.setAttributes;
            var blockProps = useBlockProps( {
                style: { display: 'flex', gap: '20px' }
            } );

            return el(
                'div',
                blockProps,
                renderColumn( attributes, setAttributes, 'titlePros', 'Título (prós)', 'pros', 'Prós', '#3fb54a' ),
                renderColumn( attributes, setAttributes, 'titleCons', 'Título (contras)', 'cons', 'Contras', '#d64545' )
            );
        },

        save: function () {
            return null;
        }
    } );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components );
