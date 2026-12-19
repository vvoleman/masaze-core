/**
 * Opakovač častých dotazů: přidat, odebrat a posunout otázku. Bez závislostí.
 */
( function () {
	'use strict';

	function update( editor ) {
		var list = editor.querySelector( '.annalou-faq-editor__list' );
		var add = editor.querySelector( '[data-faq-action="add"]' );
		add.disabled = list.children.length >= Number( editor.dataset.max );
	}

	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest( '[data-faq-action]' );
		var editor = button && button.closest( '.annalou-faq-editor' );
		if ( ! editor ) {
			return;
		}
		var list = editor.querySelector( '.annalou-faq-editor__list' );
		var row = button.closest( '.annalou-faq-editor__row' );
		var action = button.dataset.faqAction;

		if ( 'add' === action ) {
			var template = editor.querySelector( '.annalou-faq-editor__template' );
			list.appendChild( template.content.cloneNode( true ) );
			list.lastElementChild.querySelector( 'input' ).focus();
		} else if ( 'remove' === action ) {
			row.remove();
		} else if ( 'up' === action && row.previousElementSibling ) {
			list.insertBefore( row, row.previousElementSibling );
		} else if ( 'down' === action && row.nextElementSibling ) {
			list.insertBefore( row.nextElementSibling, row );
		}
		update( editor );
	} );

	// Po přidání kategorie (AJAX) WordPress vyprázdní jen běžná pole; opakovač vyčistíme sami.
	document.addEventListener( 'DOMContentLoaded', function () {
		document.querySelectorAll( '.annalou-faq-editor' ).forEach( update );
		if ( window.jQuery ) {
			window.jQuery( document ).ajaxSuccess( function ( _event, _xhr, settings ) {
				if ( settings.data && -1 !== String( settings.data ).indexOf( 'action=add-tag' ) ) {
					document.querySelectorAll( '#addtag .annalou-faq-editor__list' ).forEach( function ( list ) {
						list.innerHTML = '';
						update( list.closest( '.annalou-faq-editor' ) );
					} );
				}
			} );
		}
	} );
} )();
