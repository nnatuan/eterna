/**
 * @license Copyright (c) 2003-2018, CKSource - Frederico Knabben. All rights reserved.
 * For licensing, see https://ckeditor.com/legal/ckeditor-oss-license
 */

CKEDITOR.editorConfig = function( config ) {
	// Define changes to default configuration here. For example:
	// config.language = 'fr';
	// config.uiColor = '#AADC6E';
	
	config.extraPlugins = 'fontawesome,file-manager';
	config.contentsCss = 'https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css';
	config.allowedContent = true; 

	// Tự động nhận diện Base URL (chạy tốt trên cả Localhost, thư mục con demo và Hosting thực tế)
	var siteBase = (typeof CKEDITOR !== 'undefined' && CKEDITOR.basePath)
		? CKEDITOR.basePath.replace(/\/rgn_editor\/source_editor\/?$/, '/')
		: (window.location.protocol + '//' + window.location.host + '/');

	config.Flmngr = {
		apiKey: "FLMNFLMN",
		urlFileManager: siteBase + "flmngr/flmngr.php",
		urlFiles: siteBase + "fileman/Uploads/"
	};

	config.toolbar = [
	  // ...your toolbar goes here...
	  ["Flmngr", "Upload", "ImgPen"]
	];
	
};

// cập nhật xóa sinh script tự động <script data-ts="1785122703656" src="https://cdn.flmngr.com/widgets.js?apiKey=FLMNFLMN"></script> lưu vào csdl và bị hiển thị ngoài frontend 
CKEDITOR.on('instanceReady', function(ev) {
	// Filter when loading content into editor
	ev.editor.dataProcessor.dataFilter.addRules({
		elements: {
			script: function(element) {
				if (element.attributes.src && (element.attributes.src.indexOf('flmngr.com') !== -1 || element.attributes.src.indexOf('n1ed.com') !== -1)) {
					return false; // Remove the script tag
				}
			}
		}
	}, 999);

	// Filter when retrieving content from editor
	ev.editor.dataProcessor.htmlFilter.addRules({
		elements: {
			script: function(element) {
				if (element.attributes.src && (element.attributes.src.indexOf('flmngr.com') !== -1 || element.attributes.src.indexOf('n1ed.com') !== -1)) {
					return false; // Remove the script tag
				}
			}
		}
	}, 999);
});