/**
 * Kanban Board JavaScript
 *
 * @package AdminStickyNotes
 */

(function($) {
	'use strict';

	const KanbanBoard = {
		/**
		 * Initialize
		 */
		init: function() {
			this.initSortable();
			this.bindEvents();
		},

		/**
		 * Initialize Sortable for Drag & Drop
		 */
		initSortable: function() {
			const self = this;

			// Make cards sortable
			$('.asn-column-cards').sortable({
				connectWith: '.asn-column-cards',
				handle: '.asn-kanban-card',
				placeholder: 'asn-card-placeholder',
				tolerance: 'pointer',
				cursor: 'move',
				
				start: function(event, ui) {
					ui.placeholder.height(ui.item.height());
				},

				update: function(event, ui) {
					// Only trigger if card stayed in same column
					if ($(this).find(ui.item).length > 0) {
						self.updateCardPositions($(this));
					}
				},

				receive: function(event, ui) {
					// Card moved to new column
					const columnId = $(this).data('column-id');
					const noteId = ui.item.data('note-id');
					const position = ui.item.index();
					
					self.moveCard(noteId, columnId, position);
					self.updateCardPositions($(this));
				}
			});

			// Make columns sortable
			$('.asn-kanban-board').sortable({
				items: '.asn-kanban-column',
				handle: '.asn-column-title',
				placeholder: 'asn-column-placeholder',
				tolerance: 'pointer',
				cursor: 'move',

				update: function(event, ui) {
					self.updateColumnOrder();
				}
			});
		},

		/**
		 * Bind events
		 */
		bindEvents: function() {
			const self = this;

			// Color preview update in note modal
			$(document).on('change', '#asn-note-color', function() {
				const color = $(this).val();
				$('#asn-color-preview').removeClass('color-yellow color-blue color-green color-pink color-orange color-purple');
				$('#asn-color-preview').addClass('color-' + color);
			});

			// Add column button
			$(document).on('click', '.asn-add-column-btn', function(e) {
				e.preventDefault();
				self.openColumnModal();
			});

			// Edit column button
			$(document).on('click', '.asn-edit-column-btn', function(e) {
				e.preventDefault();
				const columnId = $(this).data('column-id');
				self.editColumn(columnId);
			});

			// Delete column button
			$(document).on('click', '.asn-delete-column-btn', function(e) {
				e.preventDefault();
				if (confirm(asnData.strings.confirmDeleteColumn)) {
					const columnId = $(this).data('column-id');
					self.deleteColumn(columnId);
				}
			});

			// Column form submit
			$(document).on('submit', '#asn-column-form', function(e) {
				e.preventDefault();
				self.saveColumn();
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

			// Add card button
			$(document).on('click', '.asn-add-card-btn', function(e) {
				e.preventDefault();
				const columnId = $(this).data('column-id');
				self.addCard(columnId);
			});

			// Click card to edit
			$(document).on('click', '.asn-kanban-card', function(e) {
				// Don't trigger if clicking buttons
				if ($(e.target).closest('button').length) {
					return;
				}
				const noteId = $(this).data('note-id');
				self.editCard(noteId);
			});
		},

		/**
		 * Open column modal
		 */
		openColumnModal: function(columnData = null) {
			const $modal = $('#asn-column-modal');
			const $form = $('#asn-column-form');

			$form[0].reset();
			$('#asn-column-id').val('');

			if (columnData) {
				$('.asn-modal-title').text(asnData.strings.editNote || 'Edit Column');
				$('#asn-column-id').val(columnData.id);
				$('#asn-column-title').val(columnData.title);
				$('#asn-column-color').val(columnData.color);
			} else {
				$('.asn-modal-title').text('Add Column');
			}

			$modal.fadeIn(200);
			$('#asn-column-title').focus();
		},

		/**
		 * Close modal
		 */
		closeModal: function() {
			$('.asn-modal').fadeOut(200);
		},

		/**
		 * Save column
		 */
		saveColumn: function() {
			const self = this;
			const columnId = $('#asn-column-id').val();
			const title = $('#asn-column-title').val().trim();
			const color = $('#asn-column-color').val();

			if (!title) {
				alert('Column title is required');
				return;
			}

			const action = columnId ? 'asn_update_column' : 'asn_create_column';
			const data = {
				action: action,
				nonce: asnData.nonce,
				title: title,
				color: color
			};

			if (columnId) {
				data.column_id = columnId;
			}

			$.ajax({
				url: asnData.ajaxUrl,
				type: 'POST',
				data: data,
				success: function(response) {
					if (response.success) {
						self.closeModal();
						location.reload(); // Reload to show new column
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
		 * Edit column
		 */
		editColumn: function(columnId) {
			const $column = $('.asn-kanban-column[data-column-id="' + columnId + '"]');
			const title = $column.find('.asn-column-title').text();
			const color = $column.find('.asn-column-header').data('color');

			this.openColumnModal({
				id: columnId,
				title: title,
				color: color
			});
		},

		/**
		 * Delete column
		 */
		deleteColumn: function(columnId) {
			$.ajax({
				url: asnData.ajaxUrl,
				type: 'POST',
				data: {
					action: 'asn_delete_column',
					nonce: asnData.nonce,
					column_id: columnId
				},
				success: function(response) {
					if (response.success) {
						location.reload();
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
		 * Move card to another column
		 */
		moveCard: function(noteId, columnId, position) {
			$.ajax({
				url: asnData.ajaxUrl,
				type: 'POST',
				data: {
					action: 'asn_move_note',
					nonce: asnData.nonce,
					note_id: noteId,
					column_id: columnId,
					position: position
				},
				success: function(response) {
					if (!response.success) {
						alert(response.data.message || asnData.strings.error);
						location.reload();
					}
				},
				error: function() {
					alert(asnData.strings.error);
				}
			});
		},

		/**
		 * Update card positions in a column
		 */
		updateCardPositions: function($column) {
			const positions = {};
			$column.find('.asn-kanban-card').each(function(index) {
				positions[$(this).data('note-id')] = index;
			});

			$.ajax({
				url: asnData.ajaxUrl,
				type: 'POST',
				data: {
					action: 'asn_update_card_positions',
					nonce: asnData.nonce,
					positions: JSON.stringify(positions)
				}
			});
		},

		/**
		 * Update column order
		 */
		updateColumnOrder: function() {
			const order = [];
			$('.asn-kanban-column').each(function() {
				order.push($(this).data('column-id'));
			});

			$.ajax({
				url: asnData.ajaxUrl,
				type: 'POST',
				data: {
					action: 'asn_reorder_columns',
					nonce: asnData.nonce,
					order: JSON.stringify(order)
				}
			});
		},

		/**
		 * Add card
		 */
		addCard: function(columnId) {
			const self = this;
			const $modal = $('#asn-note-modal');
			const $form = $('#asn-note-form');

			// If modal exists (in Kanban page we need to have it)
			if ($modal.length === 0) {
				// Modal doesn't exist, create it dynamically or redirect
				alert('Please use "Add New Note" from the main menu to create a note, then drag it to this column.');
				return;
			}

			// Reset form
			$form[0].reset();
			$('#asn-note-id').val('');
			
			// Set column ID in a hidden field
			if ($('#asn-note-column-id').length === 0) {
				$form.prepend('<input type="hidden" id="asn-note-column-id" name="column_id" value="">');
			}
			$('#asn-note-column-id').val(columnId);

			// Get column name for display
			const columnName = $('.asn-kanban-column[data-column-id="' + columnId + '"]').find('.asn-column-title').text();

			// Update modal title
			$('.asn-modal-title').html('✨ ' + (asnData.strings.newNote || 'New Note') + ' → <strong>' + columnName + '</strong>');

			// Show modal
			$modal.fadeIn(200);
			$('#asn-note-title').focus();

			// Override save to include column_id
			self.overrideSaveForKanban(columnId);
		},

		/**
		 * Override save function to include column_id
		 */
		overrideSaveForKanban: function(columnId) {
			const originalSubmit = $('#asn-note-form').off('submit');
			
			$('#asn-note-form').on('submit', function(e) {
				e.preventDefault();
				
				const $submitBtn = $(this).find('button[type="submit"]');
				const title = $('#asn-note-title').val().trim();
				
				if (!title) {
					alert(asnData.strings.titleRequired || 'Title is required');
					$('#asn-note-title').focus();
					return;
				}

				$submitBtn.prop('disabled', true).text(asnData.strings.loading || 'Saving...');

				const formData = {
					action: 'asn_save_note',
					nonce: asnData.nonce,
					note_id: $('#asn-note-id').val(),
					column_id: columnId, // Add column_id
					board_position: 999, // Will be added at end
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
						$submitBtn.prop('disabled', false).text(asnData.strings.saved || 'Save Note');
						
						if (response.success) {
							// Close modal
							$('#asn-note-modal').fadeOut(200);
							// Reload page to show new card
							location.reload();
						} else {
							alert(response.data.message || asnData.strings.error);
						}
					},
					error: function() {
						$submitBtn.prop('disabled', false).text('Save Note');
						alert(asnData.strings.error);
					}
				});
			});
		},

		/**
		 * Edit card
		 */
		editCard: function(noteId) {
			const self = this;

			// Get note data via AJAX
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
							self.openNoteModal(note);
						}
					}
				},
				error: function() {
					alert(asnData.strings.error || 'Error loading note');
				}
			});
		},

		/**
		 * Open note modal for editing
		 */
		openNoteModal: function(noteData) {
			const $modal = $('#asn-note-modal');
			const $form = $('#asn-note-form');

			// Reset form
			$form[0].reset();

			// Fill form with note data
			$('#asn-note-id').val(noteData.id);
			$('#asn-note-column-id').val(noteData.column_id || '');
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
			$('#asn-color-preview').removeClass('color-yellow color-blue color-green color-pink color-orange color-purple');
			$('#asn-color-preview').addClass('color-' + noteData.color);

			// Update modal title
			$('.asn-modal-title').text(asnData.strings.editNote || 'Edit Note');

			// Show modal
			$modal.fadeIn(200);
			$('#asn-note-title').focus();

			// Override save for Kanban
			this.overrideSaveForKanban(noteData.column_id);
		}
	};

	/**
	 * Initialize when ready
	 */
	$(document).ready(function() {
		if ($('.asn-kanban-page').length) {
			KanbanBoard.init();
		}
	});

	// Expose to global scope for integration
	window.KanbanBoard = KanbanBoard;

})(jQuery);

