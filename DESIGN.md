# Website Design

The look of the public website, since 28 December 2026. The admin panel has its own simpler style.

**Reference website:** https://nayonacademy.com/html/fexo/index-2.html (Fexo, "IT Solution" homepage). We follow its layout and motion, with our own colours, text and photos. Its pictures and made-up statistics are not used.

## Colours

About 60% white and light grey, 30% navy, 10% emerald. The values are set once, at the top of `resources/css/app.css`.

| Colour | Hex | Tailwind name | Use |
|---|---|---|---|
| Navy | `#0B1F3A` | `dark` | Headings, header, footer, dark sections |
| Emerald | `#10B981` | `accent` | Buttons, icons, lines, green text on navy |
| Deep emerald | `#047857` | `primary` | Links, hover states, green text on white |
| White | `#FFFFFF` | `white` | Page background |
| Light grey | `#F1F5F9` | `soft` | Cards and quiet sections |
| Charcoal | `#1F2937` | `ink` | Body text |
| Emerald tint | `#ECFDF5` | `primary-soft` | Behind icons and initials (our addition) |

Do not put white text on emerald `#10B981`: it is too faint to read. Buttons use navy text, and white text on deep emerald when hovered.

## Fonts and shapes

- Ubuntu for headings, DM Sans for text
- Round pill buttons, 30 px corners on panels and pictures
- Section headings have a green capital label with a short line (`x-section-title`)

## Homepage order

Hero, about, technologies, services, industries, projects, team, call to action, how we work (four phases), reviews, FAQ, enquiry form, blog.

## Services page

Reference: https://nayonacademy.com/html/fexo/services.html

Photo header with the path, all services as cards (4 columns), technologies, projects slider.

- The reference has an "Our Features" section. We show our technologies there instead
- The middle card lists technologies from the published projects. The other cards come from `Technology::AREAS`
- The menu and footer link to the first card of each service group
- `x-page-hero` is the photo header. Use it for other inner pages when they are redesigned

## About page

Reference: https://nayonacademy.com/html/fexo/about.html

Photo header, our story, numbers, working process, photo with a round badge, what you can expect, call to action, team, free consultation with map and form.

- The reference has a video button. We have no company video, so a round badge links to our work. Replace it when there is a video
- The reference shows "25+ years experience". We show how many people lead the project, from the Team list
- The map is a saved OpenStreetMap picture of Sector 62, Noida. A live Google map would be blocked by our security rules and would follow visitors, which our privacy policy would have to mention. The map hides itself when the address in Company settings is no longer in Sector 62. Keep the "© OpenStreetMap contributors" line
- Photos are in `public/images/about`
- Inner pages wrap their content in `eyebrow-left`: the line stands before the green label and ends in a dot

## Notes

- Numbers are counted from the database. The "+" after projects and services is part of the design
- Sliders, counting numbers and scroll effects are in `resources/js/home.js`. They stop for visitors who ask for less motion
- The footer always shows Facebook, X, LinkedIn and YouTube. An icon becomes a link when its address is saved in the admin panel, under Company settings
- Photos are free Unsplash pictures in `public/images/home`. A service card uses `service-<slug>.webp`
