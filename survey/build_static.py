import os
import re
import shutil

def compile_php():
    print("Starting static compilation...")
    os.makedirs('dist', exist_ok=True)
    
    # Clean and copy assets folder
    if os.path.exists('dist/assets'):
        shutil.rmtree('dist/assets')
    shutil.copytree('assets', 'dist/assets')
    if os.path.exists('contact-submit.php'):
        shutil.copy2('contact-submit.php', 'dist/contact-submit.php')
    print("Assets copied.")

    # Read common modules
    with open('includes/header.php', 'r', encoding='utf-8') as f:
        header_raw = f.read()
    with open('includes/footer.php', 'r', encoding='utf-8') as f:
        footer_raw = f.read()

    # Define blog posts data for blog.php compiling
    blog_posts = [
        {
            'id': 'understanding-alta-nsps-requirements',
            'title': 'Understanding ALTA/NSPS Survey Requirements',
            'summary': 'ALTA/NSPS land surveys are vital for commercial transactions. Learn about boundary standards, title package reviews, and Table A requirements.',
            'date': 'June 10, 2026',
            'author': 'Marcus Vance, PLS',
            'category': 'ALTA Surveys',
            'img': 'assets/img/ALTA DRAWING-1.png'
        },
        {
            'id': 'prepare-field-data-efficient-drafting',
            'title': 'How to Prepare Field Data for Efficient Drafting',
            'summary': 'Reduce CAD drafting revisions and turnarounds. Clean up point files, establish point codes, and format sketches before file dispatch.',
            'date': 'May 28, 2026',
            'author': 'Sanjay Rao',
            'category': 'CAD Drafting',
            'img': 'assets/img/cad_drafting.webp'
        },
        {
            'id': 'common-boundary-survey-mistakes-to-avoid',
            'title': 'Common Boundary Survey Drafting Mistakes to Avoid',
            'summary': 'Small drawing issues cause major review loops. Read about common boundary problems including closure errors, easement exceptions overlays, and labels.',
            'date': 'May 14, 2026',
            'author': 'Tyler Kovacs',
            'category': 'Quality Control',
            'img': 'assets/img/boundary.jpg'
        },
        {
            'id': 'technology-trends-in-land-surveying',
            'title': 'Technology Trends in Land Surveying',
            'summary': 'Explore how drone LiDAR scans, 3D point cloud models, mobile GIS data layers, and automated CAD checkers are transforming modern surveying.',
            'date': 'April 22, 2026',
            'author': 'Emily Laurent',
            'category': 'GIS & Tech',
            'img': 'assets/img/gis_mapping.webp'
        },
        {
            'id': 'state-specific-surveying-regulations-guide',
            'title': 'State-Specific Surveying Regulations Guide',
            'summary': 'US boundaries and plat recordings are governed by diverse state statutes. Learn how drafting teams adapt to specific state boundary laws.',
            'date': 'April 05, 2026',
            'author': 'Marcus Vance, PLS',
            'category': 'Regulations',
            'img': 'assets/img/drone_survey.webp'
        }
    ]

    # Map of page filenames to parse
    files_to_compile = [
        'index.php', 'about.php', 'services.php',
        # Land Surveying
        'service-boundary.php', 'service-topographic.php', 'service-alta.php',
        'service-mortgage.php', 'service-house-location.php', 'service-tree-location.php',
        'service-as-built.php', 'service-subdivision.php',
        # Land Development
        'service-subdivision-layout.php', 'service-grading-drainage.php', 'service-utility-plan.php',
        'service-erosion-control.php', 'service-site-plan.php', 'service-road-improvement.php',
        # Piping Network Design
        'service-water-network.php', 'service-sewer-network.php', 'service-storm-drainage.php',
        'service-fire-line.php', 'service-pipe-profiles.php', 'service-clash-review.php',
        # Architectural Drafting
        'service-architectural-schematic.php', 'service-architectural-cd.php', 'service-architectural-permit.php',
        'service-architectural-asbuilt.php', 'service-architectural-bim.php', 'service-architectural-renovation.php',
        # Mechanical Object Design
        'service-mechanical-3d.php', 'service-mechanical-shop.php', 'service-mechanical-assembly.php',
        'service-mechanical-gdt.php', 'service-mechanical-reverse.php', 'service-mechanical-conversion.php',
        # Others
        'service-easement.php', 'service-structural.php',
        'team.php', 'projects.php', 'blog.php', 'blog-detail.php', 'privacy.php', 'terms.php',
        'contact.php'
    ]

    for fname in files_to_compile:
        if not os.path.exists(fname):
            print(f"Skipping missing file: {fname}")
            continue

        with open(fname, 'r', encoding='utf-8') as f:
            content = f.read()

        # Parse PHP page variables defined before header include
        page_title = "ArcusCAD | Land Survey Drafting Support"
        meta_desc = "ArcusCAD provides professional civil drafting support services."
        active_page = "home"

        title_match = re.search(r'\$page_title\s*=\s*["\']([^"\']+)["\']', content)
        if title_match:
            page_title = title_match.group(1)

        desc_match = re.search(r'\$meta_desc\s*=\s*["\']([^"\']+)["\']', content)
        if desc_match:
            meta_desc = desc_match.group(1)

        active_match = re.search(r'\$active_page\s*=\s*["\']([^"\']+)["\']', content)
        if active_match:
            active_page = active_match.group(1)

        # 1. Compile Header
        # Remove variables setup php block from start of file
        header_compiled = re.sub(r'<\?php[\s\S]*?\?>', '', header_raw, count=1)
        
        # Replace title, description, and active status marks
        header_compiled = header_compiled.replace('<?php echo htmlspecialchars($page_title); ?>', page_title)
        header_compiled = header_compiled.replace('<?php echo htmlspecialchars($meta_desc); ?>', meta_desc)
        header_compiled = header_compiled.replace("https://arcuscad.com/<?php echo ($active_page == 'home') ? '' : $active_page . '.php'; ?>", f"{active_page}.html")
        header_compiled = header_compiled.replace("<?php echo ($active_page == 'home') ? 'navbar-light bg-transparent position-absolute w-100' : 'navbar-dark bg-dark sticky-top'; ?>", 
                                                  'navbar-light bg-transparent position-absolute w-100' if active_page == 'home' else 'navbar-dark bg-dark sticky-top')
        header_compiled = header_compiled.replace("style=\"<?php echo ($active_page == 'home') ? 'display:block;' : 'display:none;'; ?>\"", 'style="display:block;"' if active_page == 'home' else 'style="display:none;"')
        header_compiled = header_compiled.replace("style=\"<?php echo ($active_page == 'home') ? 'display:none;' : 'display:block;'; ?>\"", 'style="display:none;"' if active_page == 'home' else 'style="display:block;"')

        # Replace navigation active page highlights
        nav_items = ['home', 'about', 'team', 'projects', 'blog', 'contact']
        for item in nav_items:
            placeholder = f"<?php echo ($active_page == '{item}') ? 'active' : ''; ?>"
            header_compiled = header_compiled.replace(placeholder, 'active' if active_page == item else '')
        
        # Large dropdown service active marker
        header_compiled = header_compiled.replace("<?php echo (strpos($active_page, 'service') !== false) ? 'active' : ''; ?>", 'active' if 'service' in active_page else '')

        # 2. Compile Footer
        footer_compiled = footer_raw.replace("<?php echo date('Y'); ?>", "2026")

        # 3. Assemble Core Content
        # Remove top php section
        body_content = re.sub(r'^<\?php[\s\S]*?include\s+[\'"]includes/header\.php[\'"];\s*\?>', '', content)
        # Remove bottom php footer include
        body_content = re.sub(r'<\?php\s+include\s+[\'"]includes/footer\.php[\'"];\s*\?>', '', body_content)

        # Specific page replacements:
        if fname == 'index.php':
            # Remove PHP counter references if any, replace with static structures
            pass
        elif fname == 'contact.php':
            # Math captcha values replacement
            body_content = body_content.replace('<?php echo $num1; ?>', '7')
            body_content = body_content.replace('<?php echo $num2; ?>', '5')
            body_content = body_content.replace('<?php echo ($prefilled_service == \'boundary\') ? \'selected\' : \'\'; ?>', 'selected')
            body_content = body_content.replace('<?php echo htmlspecialchars($prefilled_msg); ?>', '')
            # Remove alerts php conditions
            body_content = re.sub(r'<\?php\s+if\s*\(isset\(\$_GET\[\'status\'\]\).*?<\?php\s+endif;\s*\?>', '', body_content, flags=re.DOTALL)
        elif fname == 'blog.php':
            # Compile posts listing loop manually
            post_loop_match = re.search(r'<\?php\s+foreach\s*\(\$posts\s+as\s+\$post\):\s*\?>(.*?)<\?php\s+endforeach;\s*\?>', body_content, re.DOTALL)
            if post_loop_match:
                template = post_loop_match.group(1)
                compiled_list = ""
                for post in blog_posts:
                    rendered = template.replace("<?php echo $post['img']; ?>", post['img'])
                    rendered = rendered.replace("<?php echo htmlspecialchars($post['title']); ?>", post['title'])
                    rendered = rendered.replace("<?php echo $post['id']; ?>", post['id'])
                    rendered = rendered.replace("<?php echo $post['date']; ?>", post['date'])
                    rendered = rendered.replace("<?php echo htmlspecialchars($post['category']); ?>", post['category'])
                    rendered = rendered.replace("<?php echo htmlspecialchars($post['summary']); ?>", post['summary'])
                    rendered = rendered.replace("<?php echo htmlspecialchars($post['author']); ?>", post['author'])
                    compiled_list += rendered
                body_content = body_content.replace(post_loop_match.group(0), compiled_list)
        elif fname == 'blog-detail.php':
            # Compile blog-detail dynamically by creating separate detail files, and compile a single sample blog-detail.html showing the first post
            first_post_id = 'understanding-alta-nsps-requirements'
            first_post_data = {
                'title': 'Understanding ALTA/NSPS Survey Requirements',
                'date': 'June 10, 2026',
                'author': 'Marcus Vance, PLS',
                'category': 'ALTA Surveys',
                'img': 'assets/img/ALTA DRAWING-1.png',
                'content': '''
                    <p class="lead">ALTA/NSPS Land Title Surveys represent the gold standard of commercial land boundary mapping. They are mandatory for major real estate closings and refinancing packages across the United States.</p>
                    <p>Unlike standard boundary surveys, ALTA surveys must strictly adhere to the national standards set jointly by the American Land Title Association and the National Society of Professional Surveyors. The drawing serves as an overlay of legal boundary configurations, physical field conditions, and title commitment restrictions.</p>
                    
                    <h4 class="mt-4">Critical Elements of an ALTA Survey Plat:</h4>
                    <ul>
                        <li><strong>Title Exceptions Mapping (Schedule B, Part II):</strong> The drafting team must read the title package exception items and physically plot all easements, setbacks, and land restrictions onto the survey boundary.</li>
                        <li><strong>Table A Options:</strong> Table A lists optional requirements (such as parking slot counts, structural dimensions, overhead utility lines, and topographic contours) that the surveyor must map depending on lender requests.</li>
                        <li><strong>Encroachments Checklist:</strong> Plotting fence lines, building encroachments, shared access ways, and utility pole easements that cross property limits.</li>
                    </ul>
                    
                    <h4 class="mt-4">The Role of CAD Support:</h4>
                    <p>Drafting an ALTA/NSPS survey requires extensive time because of the volume of title documents that must be translated into CAD lines. Outsourcing the drafting phase to ArcusCAD allows surveying firms to save up to 40% in project cycles, ensuring transaction closings occur on schedule.</p>
                '''
            }
            body_content = body_content.replace("<?php echo $post['img']; ?>", first_post_data['img'])
            body_content = body_content.replace("<?php echo htmlspecialchars($post['title']); ?>", first_post_data['title'])
            body_content = body_content.replace("<?php echo htmlspecialchars($post['category']); ?>", first_post_data['category'])
            body_content = body_content.replace("<?php echo $post['date']; ?>", first_post_data['date'])
            body_content = body_content.replace("<?php echo htmlspecialchars($post['author']); ?>", first_post_data['author'])
            body_content = body_content.replace("<?php echo $post['content']; ?>", first_post_data['content'])

            # Render related posts list in sidebar
            sidebar_list = ""
            for post_key, p in [
                ('prepare-field-data-efficient-drafting', {'title': 'How to Prepare Field Data for Efficient Drafting', 'date': 'May 28, 2026'}),
                ('common-boundary-survey-mistakes-to-avoid', {'title': 'Common Boundary Survey Drafting Mistakes to Avoid', 'date': 'May 14, 2026'}),
                ('technology-trends-in-land-surveying', {'title': 'Technology Trends in Land Surveying', 'date': 'April 22, 2026'}),
                ('state-specific-surveying-regulations-guide', {'title': 'State-Specific Surveying Regulations Guide', 'date': 'April 05, 2026'})
            ]:
                sidebar_list += f'''
                <li class="mb-3">
                    <a href="blog-detail.html?id={post_key}" class="text-dark fw-bold" style="font-size: 14px;">
                        <i class="fas fa-chevron-right me-2 text-warning"></i> {p['title']}
                    </a>
                    <div class="text-muted small ms-3">{p['date']}</div>
                </li>'''
            
            sidebar_match = re.search(r'<\?php\s+foreach\s*\(\$posts\s+as\s+\$key\s*=>\s*\$p\):\s*\?>.*?<\?php\s+endif;\s*<\?php\s+endforeach;\s*\?>', body_content, re.DOTALL)
            if sidebar_match:
                body_content = body_content.replace(sidebar_match.group(0), sidebar_list)

        # Replace any other leftover PHP tags with empty space
        body_content = re.sub(r'<\?php[\s\S]*?\?>', '', body_content)

        # Assemble full page
        full_html = header_compiled + body_content + footer_compiled

        # Convert links to .html files for local static browsing
        full_html = re.sub(r'href=["\']([a-zA-Z0-9_-]+)\.php(#.*?)?["\']', lambda m: f'href="{m.group(1)}.html{m.group(2) or ""}"', full_html)

        # Write out compiled file
        dest_name = fname.replace('.php', '.html')
        dest_path = os.path.join('dist', dest_name)
        with open(dest_path, 'w', encoding='utf-8') as f:
            f.write(full_html)
        print(f"Compiled: {fname} -> {dest_path}")

    print("Static compilation completed successfully!")

if __name__ == '__main__':
    compile_php()
