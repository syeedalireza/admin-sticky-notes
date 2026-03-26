/**
 * Admin Sticky Notes - Main JavaScript
 *
 * @package AdminStickyNotes
 */

(function($) {
	'use strict';

	/**
	 * Admin Sticky Notes Object
	 */
	const AdminStickyNotes = {
		/**
		 * Initialize
		 */
		init: function() {
			// Add Persian class if needed
			if (asnData.isPersian) {
				$('body').addClass('asn-persian');
			}

			// Load notes
			this.loadNotes();

			// Event listeners
			this.bindEvents();
		},

		/**
		 * Bind events
		 */
		bindEvents: function() {
			const self = this;

			// Add note button
			$(document).on('click', '.asn-add-note, .asn-add-note-widget', function(e) {
				e.preventDefault();
				self.openModal();
			});

			// Color preview update
			$(document).on('change', '#asn-note-color', function() {
				self.updateColorPreview($(this).val());
			});

			// Close modal
			$(document).on('click', '.asn-modal-close', function() {
				self.closeModal();
			});

			// Close modal on backdrop click
			$(document).on('click', '.asn-modal', function(e) {
				if ($(e.target).hasClass('asn-modal')) {
					self.closeModal();
				}
			});

			// Close modal on ESC key
			$(document).keyup(function(e) {
				if (e.key === 'Escape' && $('#asn-note-modal').is(':visible')) {
					self.closeModal();
				}
			});

			// Form submission
			$(document).on('submit', '#asn-note-form', function(e) {
				e.preventDefault();
				self.saveNote();
			});

			// Edit note
			$(document).on('click', '.asn-edit-note', function() {
				const noteId = $(this).data('note-id');
				self.editNote(noteId);
			});

			// Delete note
			$(document).on('click', '.asn-delete-note', function() {
				if (confirm(asnData.strings.confirmDelete)) {
					const noteId = $(this).data('note-id');
					self.deleteNote(noteId);
				}
			});

			// Toggle complete
			$(document).on('click', '.asn-toggle-complete', function() {
				const noteId = $(this).data('note-id');
				self.toggleComplete(noteId);
			});

			// Apply filters
			$(document).on('click', '.asn-apply-filters', function() {
				self.loadNotes();
			});

			// Search on Enter key
			$(document).on('keypress', '.asn-search', function(e) {
				if (e.which === 13) {
					e.preventDefault();
					self.loadNotes();
				}
			});
		},

		/**
		 * Load notes
		 */
		loadNotes: function() {
			const self = this;

			$('.asn-loading').show();
			$('.asn-notes-grid').empty();
			$('.asn-no-notes').hide();

			const statusValue = $('.asn-filter-status').val();
			
			const filters = {
				action: 'asn_get_notes',
				nonce: asnData.nonce,
				search: $('.asn-search').val(),
				note_type: $('.asn-filter-type').val(),
				priority: $('.asn-filter-priority').val(),
				is_completed: statusValue // Send as-is (empty string for "All")
			};

			$.ajax({
				url: asnData.ajaxUrl,
				type: 'POST',
				data: filters,
				success: function(response) {
					$('.asn-loading').hide();
					
					if (response.success && response.data.notes.length > 0) {
						self.displayNotes(response.data.notes);
					} else {
						$('.asn-no-notes').show();
					}
				},
				error: function() {
					$('.asn-loading').hide();
					self.showNotice(asnData.strings.error, 'error');
				}
			});
		},

		/**
		 * Display notes
		 */
		displayNotes: function(notes) {
			const $grid = $('.asn-notes-grid');
			$grid.empty();

			notes.forEach(function(note) {
				const $card = $('<div>', {
					class: 'asn-note-card asn-color-' + note.color + (note.is_completed == 1 ? ' asn-completed' : ''),
					'data-note-id': note.id
				});

				// Priority badge
				const $priority = $('<span>', {
					class: 'asn-note-priority asn-priority-' + note.priority,
					text: note.priority.toUpperCase()
				});

				// Header
				const $header = $('<div>', {
					class: 'asn-note-header'
				});

				const $title = $('<h3>', {
					class: 'asn-note-title',
					text: note.title
				});

				const $meta = $('<div>', {
					class: 'asn-note-meta'
				});

				const $type = $('<span>', {
					class: 'asn-note-type asn-type-' + note.note_type,
					text: note.note_type.charAt(0).toUpperCase() + note.note_type.slice(1)
				});

				$meta.append($type);

				if (note.category) {
					$meta.append($('<span>', {
						class: 'asn-note-category',
						html: '<span class="dashicons dashicons-category"></span> ' + note.category
					}));
				}

				$header.append($title, $meta);

				// Content
				const $content = $('<div>', {
					class: 'asn-note-content',
					html: note.content ? note.content.substring(0, 200) : ''
				});

				// Due date
				let $dueDate = null;
				if (note.due_date) {
					const dueDate = new Date(note.due_date);
					const now = new Date();
					const isOverdue = dueDate < now && note.is_completed == 0;
					
					$dueDate = $('<div>', {
						class: 'asn-note-due-date' + (isOverdue ? ' overdue' : ''),
						html: '<span class="dashicons dashicons-calendar-alt"></span> ' + formatDate(dueDate)
					});
				}

				// Actions
				const $actions = $('<div>', {
					class: 'asn-note-actions'
				});

				const $editBtn = $('<button>', {
					class: 'button asn-edit-note',
					type: 'button',
					'data-note-id': note.id
				});
				$editBtn.html('<span class="dashicons dashicons-edit"></span> <span>Edit</span>');

				const $completeBtn = $('<button>', {
					class: 'button asn-toggle-complete',
					type: 'button',
					'data-note-id': note.id
				});
				if (note.is_completed == 1) {
					$completeBtn.html('<span class="dashicons dashicons-yes"></span> <span>Completed</span>');
				} else {
					$completeBtn.html('<span class="dashicons dashicons-yes-alt"></span> <span>Complete</span>');
				}

				const $deleteBtn = $('<button>', {
					class: 'button asn-delete-note',
					type: 'button',
					'data-note-id': note.id
				});
				$deleteBtn.html('<span class="dashicons dashicons-trash"></span> <span>Delete</span>');

				$actions.append($editBtn, $completeBtn, $deleteBtn);

				// Assemble card
				$card.append($priority, $header, $content);
				if ($dueDate) {
					$card.append($dueDate);
				}
				$card.append($actions);

				$grid.append($card);
			});

			// Format date helper function
			function formatDate(date) {
				if (asnData.isPersian) {
					// Simple Persian date format (you can use a library for more accuracy)
					return date.toLocaleDateString('fa-IR');
				}
				return date.toLocaleDateString();
			}
		},

		/**
		 * Open modal
		 */
		openModal: function(noteData = null) {
			const self = this;
			const $modal = $('#asn-note-modal');
			const $form = $('#asn-note-form');

			// Reset form
			$form[0].reset();
			$('#asn-note-id').val('');

			if (noteData) {
				// Edit mode
				$('.asn-modal-title').text(asnData.strings.editNote);
				$('#asn-note-id').val(noteData.id);
				$('#asn-note-title').val(noteData.title);
				$('#asn-note-content').val(noteData.content);
				$('#asn-note-type').val(noteData.note_type);
				$('#asn-note-priority').val(noteData.priority);
				$('#asn-note-color').val(noteData.color);
				$('#asn-note-category').val(noteData.category);
				$('#asn-note-tags').val(noteData.tags);
				$('#asn-note-due-date').val(noteData.due_date ? noteData.due_date.split(' ')[0] : '');
				$('#asn-note-public').prop('checked', noteData.is_public == 1);
				
				// Update color preview
				self.updateColorPreview(noteData.color);
			} else {
				// Add mode
				$('.asn-modal-title').text(asnData.strings.newNote);
				// Set default color preview
				self.updateColorPreview('yellow');
			}

			$modal.fadeIn(200);
			$('#asn-note-title').focus();
		},

		/**
		 * Close modal
		 */
		closeModal: function() {
			$('#asn-note-modal').fadeOut(200);
		},

		/**
		 * Save note
		 */
		saveNote: function() {
			const self = this;
			const $form = $('#asn-note-form');
			const $submitBtn = $form.find('button[type="submit"]');

			// Validate
			const title = $('#asn-note-title').val().trim();
			if (!title) {
				alert(asnData.strings.titleRequired);
				$('#asn-note-title').focus();
				return;
			}

			$submitBtn.prop('disabled', true).text(asnData.strings.loading);

			const formData = {
				action: 'asn_save_note',
				nonce: asnData.nonce,
				note_id: $('#asn-note-id').val(),
				title: $('#asn-note-title').val(),
				content: $('#asn-note-content').val(),
				note_type: $('#asn-note-type').val(),
				priority: $('#asn-note-priority').val(),
				color: $('#asn-note-color').val(),
				category: $('#asn-note-category').val(),
				tags: $('#asn-note-tags').val(),
				due_date: $('#asn-note-due-date').val(),
				is_public: $('#asn-note-public').is(':checked') ? 1 : 0
			};

			$.ajax({
				url: asnData.ajaxUrl,
				type: 'POST',
				data: formData,
				success: function(response) {
					$submitBtn.prop('disabled', false).text('Save Note');
					
					if (response.success) {
						self.showNotice(asnData.strings.saved, 'success');
						self.closeModal();
						self.loadNotes();
					} else {
						alert(response.data.message || asnData.strings.error);
					}
				},
				error: function() {
					$submitBtn.prop('disabled', false).text('Save Note');
					alert(asnData.strings.error);
				}
			});
		},

		/**
		 * Edit note
		 */
		editNote: function(noteId) {
			const self = this;

			$.ajax({
				url: asnData.ajaxUrl,
				type: 'POST',
				data: {
					action: 'asn_get_notes',
					nonce: asnData.nonce
				},
				success: function(response) {
					if (response.success) {
						const note = response.data.notes.find(n => n.id == noteId);
						if (note) {
							self.openModal(note);
						}
					}
				}
			});
		},

		/**
		 * Delete note
		 */
		deleteNote: function(noteId) {
			const self = this;

			$.ajax({
				url: asnData.ajaxUrl,
				type: 'POST',
				data: {
					action: 'asn_delete_note',
					nonce: asnData.nonce,
					note_id: noteId
				},
				success: function(response) {
					if (response.success) {
						self.showNotice(asnData.strings.deleted, 'success');
						self.loadNotes();
					} else {
						alert(response.data.message || asnData.strings.error);
					}
				},
				error: function() {
					alert(asnData.strings.error);
				}
			});
		},

		/**
		 * Toggle complete
		 */
		toggleComplete: function(noteId) {
			const self = this;

			$.ajax({
				url: asnData.ajaxUrl,
				type: 'POST',
				data: {
					action: 'asn_toggle_complete',
					nonce: asnData.nonce,
					note_id: noteId
				},
				success: function(response) {
					if (response.success) {
						self.loadNotes();
					} else {
						alert(response.data.message || asnData.strings.error);
					}
				},
				error: function() {
					alert(asnData.strings.error);
				}
			});
		},

		/**
		 * Show notice
		 */
		showNotice: function(message, type = 'success') {
			const $notice = $('<div>', {
				class: 'notice notice-' + type + ' is-dismissible',
				html: '<p>' + message + '</p>'
			});

			$('.wrap h1').after($notice);

			setTimeout(function() {
				$notice.fadeOut(300, function() {
					$(this).remove();
				});
			}, 3000);
		},

		/**
		 * Update color preview
		 */
		updateColorPreview: function(color) {
			const $preview = $('#asn-color-preview');
			// Remove all color classes
			$preview.removeClass('color-yellow color-blue color-green color-pink color-orange color-purple');
			// Add new color class
			$preview.addClass('color-' + color);
		}
	};

	/**
	 * Initialize when document is ready
	 */
	$(document).ready(function() {
		if (typeof asnData !== 'undefined') {
			AdminStickyNotes.init();
		}
	});

})(jQuery);

