# Settings

The settings (**Glossary > Settings**, security context `sulu.glossary.settings`) are a singleton entity (table `glossary_entry_settings`):

- Display header, hero and breadcrumbs on the detail page
- The overview page of the glossary (used as intermediate page for breadcrumbs)

Use them in templates:

```twig
{% set settings = load_glossary_settings() %}
{% if settings.toggleBreadcrumbs %}
    ...
{% endif %}
```

The switches only work where a template asks for them: the bundled default view does not use them. As long as the settings were never saved, `load_glossary_settings()` returns an empty object whose values are `null`; `{% if settings.toggleBreadcrumbs %}` then counts as off.

REST: `GET|PUT /admin/api/glossary-settings` (route names `sulu_glossary.get_glossary_settings` and `sulu_glossary.put_glossary_settings`). Changes are written to the activity log.
