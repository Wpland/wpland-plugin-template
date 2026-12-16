<?php

declare(strict_types=1);

namespace WPLand\Core\UI;

final class ClientMessages
{
    public static function messages(): array
    {
        return [
            'configurationError' => __('Invalid admin configuration.', WPLAND_CORE),
            'networkError' => __('The server could not be reached.', WPLAND_CORE),
            'invalidEndpoint' => __('Invalid request endpoint.', WPLAND_CORE),
            'invalidSchema' => __('Invalid page schema.', WPLAND_CORE),
            'loadError' => __('The page could not be loaded.', WPLAND_CORE),
            'noPages' => __('No pages are available.', WPLAND_CORE),
            'pagesError' => __('The page list could not be loaded.', WPLAND_CORE),
            'sections' => __('Sections', WPLAND_CORE),
            'loading' => __('Loading...', WPLAND_CORE),
            'retry' => __('Try again', WPLAND_CORE),
            'dismiss' => __('Dismiss notification', WPLAND_CORE),
            'saved' => __('Changes saved.', WPLAND_CORE),
            'saveError' => __('Changes could not be saved.', WPLAND_CORE),
            'unsupportedField' => __('Unsupported field type.', WPLAND_CORE),
            'unsupportedPage' => __('Unsupported page type.', WPLAND_CORE),
            'saving' => __('Saving...', WPLAND_CORE),
            'save' => __('Save', WPLAND_CORE),
            'choose' => __('Choose an option', WPLAND_CORE),
            'noResults' => __('No results found', WPLAND_CORE),
            'noOptions' => __('No options available', WPLAND_CORE),
            'required' => __('This field is required.', WPLAND_CORE),
            'reviewFields' => __('Please correct the errors in the form.', WPLAND_CORE),
            'back' => __('Back', WPLAND_CORE),
            'previous' => __('Previous', WPLAND_CORE),
            'next' => __('Next', WPLAND_CORE),
            'pagination' => __('Pagination', WPLAND_CORE),
            'delete' => __('Delete', WPLAND_CORE),
            'addRow' => __('Add row', WPLAND_CORE),
            'deleteSelected' => __('Delete selected', WPLAND_CORE),
            'cancel' => __('Cancel', WPLAND_CORE),
            'deleting' => __('Deleting...', WPLAND_CORE),
            'deleteEntity' => __('Delete {item}', WPLAND_CORE),
            'deleteSelectedEntities' => __('Delete selected {items}', WPLAND_CORE),
            'deleteOneMessage' => __('Are you sure you want to delete this {item}? This action cannot be undone.', WPLAND_CORE),
            'deleteManyMessage' => __('Are you sure you want to delete {count} selected {items}? This action cannot be undone.', WPLAND_CORE),
        ];
    }

    public static function refreshSettings(): string
    {
        return __('Refresh settings', WPLAND_CORE);
    }

    public static function settingsRefreshed(): string
    {
        return __('Settings refreshed.', WPLAND_CORE);
    }
}
