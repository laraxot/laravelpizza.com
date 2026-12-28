<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Article',
        'plural' => 'Articles',
        'group' => [
            'name' => 'Content',
        ],
        'label' => 'Articles',
        'plural_label' => 'Articles',
        'navigation_group' => 'Blog',
        'navigation_icon' => 'heroicon-o-document-text',
        'navigation_sort' => 1,
        'description' => 'Full management of blog articles',
    ],
    'rating' => [
        'no_import' => 'No digits entered',
        'import_zero' => 'No digits entered',
        'import_min' => 'You have exceeded the amount of :credits: credits',
        'no_choice' => 'No option chosen',
    ],
    'single_expired' => 'Expired',
    'expired' => 'Item has expired, no more bets can be placed',
    'no_vote' => 'Sorry, but this vote has been closed by :TIME, please try making another prediction',
    'your_bet' => 'Your prediction',
    'your_amount' => 'Prediction',
    'if_win' => 'If you win',
    'sell' => 'Sell',
    'time_left' => 'Time left: :days days, :hours hours, :minutes minutes',
    'fields' => [
        'id' => [
            'label' => 'ID',
            'tooltip' => 'Unique identifier of the article',
        ],
        'title' => [
            'label' => 'Title',
            'tooltip' => 'Article title',
            'placeholder' => 'Enter the article title',
            'help' => 'The title should be descriptive and engaging',
        ],
        'slug' => [
            'label' => 'Slug',
            'tooltip' => 'URL-friendly identifier',
            'placeholder' => 'article-title',
            'help' => 'The slug is generated automatically from the title',
        ],
        'content' => [
            'label' => 'Content',
            'tooltip' => 'Main content of the article',
            'placeholder' => 'Write the article content...',
            'help' => 'Use the rich text editor to format the content',
        ],
        'excerpt' => [
            'label' => 'Excerpt',
            'tooltip' => 'Short description of the article',
            'placeholder' => 'Write a short summary...',
            'help' => 'The excerpt is shown in previews and meta tags',
        ],
        'featured_image' => [
            'label' => 'Featured image',
            'tooltip' => 'Main image of the article',
            'placeholder' => 'Select an image',
            'help' => 'The featured image is shown in previews',
        ],
        'status' => [
            'label' => 'Status',
            'tooltip' => 'Publication status of the article',
            'placeholder' => 'Select the status',
            'help' => 'Articles can be draft, in review or published',
            'options' => [
                'draft' => 'Draft',
                'review' => 'In review',
                'published' => 'Published',
                'archived' => 'Archived',
            ],
        ],
        'published_at' => [
            'label' => 'Publication date',
            'tooltip' => 'Date when the article becomes visible',
            'placeholder' => 'Select the publication date',
            'help' => 'The article will be visible to readers from this date',
        ],
        'author_id' => [
            'label' => 'Author',
            'tooltip' => 'Author of the article',
            'placeholder' => 'Select the author',
            'help' => 'The author is responsible for the article content',
        ],
        'category_id' => [
            'label' => 'Category',
            'tooltip' => 'Article category',
            'placeholder' => 'Select the category',
            'help' => 'The category helps organize and classify articles',
        ],
        'tags' => [
            'label' => 'Tags',
            'tooltip' => 'Tags to categorize the article',
            'placeholder' => 'Add tags separated by commas',
            'help' => 'Tags help readers find related articles',
        ],
        'meta_title' => [
            'label' => 'Meta title',
            'tooltip' => 'Title for search engines',
            'placeholder' => 'Enter the meta title',
            'help' => 'The meta title is shown in search results',
        ],
        'meta_description' => [
            'label' => 'Meta description',
            'tooltip' => 'Description for search engines',
            'placeholder' => 'Enter the meta description',
            'help' => 'The meta description is shown in search results',
        ],
        'is_featured' => [
            'label' => 'Featured',
            'tooltip' => 'Featured article',
            'help' => 'Featured articles are shown in prominent positions',
        ],
        'allow_comments' => [
            'label' => 'Allow comments',
            'tooltip' => 'Enable comments for this article',
            'help' => 'Comments let readers interact with the article',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'New article',
            'tooltip' => 'Create a new article',
            'success' => 'Article created successfully',
            'error' => 'Error while creating the article',
        ],
        'edit' => [
            'label' => 'Edit article',
            'tooltip' => 'Edit the selected article',
            'success' => 'Article updated successfully',
            'error' => 'Error while updating the article',
        ],
        'delete' => [
            'label' => 'Delete article',
            'tooltip' => 'Delete the selected article',
            'success' => 'Article deleted successfully',
            'error' => 'Error while deleting the article',
            'confirmation' => 'Are you sure you want to delete this article? This action cannot be undone.',
        ],
        'publish' => [
            'label' => 'Publish article',
            'tooltip' => 'Publish the article now',
            'success' => 'Article published successfully',
            'error' => 'Error while publishing the article',
        ],
        'unpublish' => [
            'label' => 'Unpublish',
            'tooltip' => 'Remove the article from publication',
            'success' => 'Article unpublished',
            'error' => 'Error while unpublishing the article',
        ],
        'duplicate' => [
            'label' => 'Duplicate article',
            'tooltip' => 'Create a copy of the article',
            'success' => 'Article duplicated successfully',
            'error' => 'Error while duplicating the article',
        ],
        'preview' => [
            'label' => 'Preview',
            'tooltip' => 'View the article preview',
        ],
    ],
    'validation' => [
        'title' => [
            'required' => 'The title is required',
            'min' => 'The title must be at least :min characters',
            'max' => 'The title may not be longer than :max characters',
            'unique' => 'An article with this title already exists',
        ],
        'slug' => [
            'required' => 'The slug is required',
            'unique' => 'An article with this slug already exists',
            'regex' => 'The slug may only contain lowercase letters, numbers and hyphens',
        ],
        'content' => [
            'required' => 'The content is required',
            'min' => 'The content must be at least :min characters',
        ],
        'excerpt' => [
            'max' => 'The excerpt may not be longer than :max characters',
        ],
        'status' => [
            'required' => 'The status is required',
            'in' => 'The selected status is not valid',
        ],
        'published_at' => [
            'date' => 'The publication date must be a valid date',
            'after_or_equal' => 'The publication date must be today or later',
        ],
        'author_id' => [
            'required' => 'The author is required',
            'exists' => 'The selected author does not exist',
        ],
        'category_id' => [
            'required' => 'The category is required',
            'exists' => 'The selected category does not exist',
        ],
        'meta_title' => [
            'max' => 'The meta title may not be longer than :max characters',
        ],
        'meta_description' => [
            'max' => 'The meta description may not be longer than :max characters',
        ],
    ],
    'filters' => [
        'status' => [
            'label' => 'Status',
            'placeholder' => 'Filter by status',
        ],
        'author' => [
            'label' => 'Author',
            'placeholder' => 'Filter by author',
        ],
        'category' => [
            'label' => 'Category',
            'placeholder' => 'Filter by category',
        ],
        'published_at' => [
            'label' => 'Publication date',
            'placeholder' => 'Filter by publication date',
        ],
        'search' => [
            'label' => 'Search',
            'placeholder' => 'Search articles...',
        ],
    ],
    'stats' => [
        'total' => [
            'label' => 'Total articles',
            'description' => 'Total number of articles',
        ],
        'published' => [
            'label' => 'Published articles',
            'description' => 'Number of published articles',
        ],
        'draft' => [
            'label' => 'Drafts',
            'description' => 'Number of draft articles',
        ],
        'recent' => [
            'label' => 'Recent articles',
            'description' => 'Articles published in the last 7 days',
        ],
    ],
    'empty_states' => [
        'no_articles' => 'No articles found',
        'no_published_articles' => 'No published articles',
        'no_draft_articles' => 'No drafts found',
        'create_first' => 'Create your first article to get started',
    ],
    'help' => [
        'title' => 'The article title should be descriptive and engaging to attract readers',
        'slug' => 'The slug is used in the article URL. It is generated from the title but can be customized',
        'content' => 'Use the rich text editor to format the article. You can add images, links and formatting',
        'excerpt' => 'The excerpt is shown in article previews and in meta tags for search engines',
        'featured_image' => 'The featured image is shown in article previews and social shares',
        'status' => 'Articles can be saved as draft, sent for review or published immediately',
        'published_at' => 'The publication date decides when the article becomes visible to readers',
        'seo' => 'Meta tags help search engines understand and index the article content',
    ],
];
