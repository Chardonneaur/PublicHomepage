# PublicHomepage

Shows a public information page on the Matomo homepage for anonymous visitors instead of only the login box.

> **Warning**
>
> This plugin is experimental and was coded using [Claude Code](https://claude.ai).
> It is provided without any warranty regarding quality, stability, or performance.
> This is a community project and is not officially supported by Matomo.

This plugin replaces Matomo's default anonymous homepage (`/index.php`) with a public information page that can include:

- tracked websites visible to the anonymous user
- IP anonymization status
- Do Not Track status
- active geolocation provider
- links to login and built-in opt-out

## Customize content

As super user:

- Go to `Administration > System > Public homepage`
- Edit the "Custom public content" text and save

Optional template customization:

- `plugins/PublicHomepage/templates/index.twig`

## Notes

- Only plain homepage requests are replaced.
- Explicit requests like `?module=Login&action=login` are untouched.
