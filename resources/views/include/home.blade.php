@include('include.header', ['title' => 'Home'])

<main>
    <section style="text-align: center; padding: 3rem 1rem; background: #ffffff; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
        <h1 style="font-size: 2.25rem; margin-bottom: 1rem;">Welcome to the Home Page</h1>
        <p style="font-size: 1.1rem; color: #4b5563; margin-bottom: 1.5rem;">
            This is home page uses Blade's directive to load reusable header and footer templates.
        </p>
        <button id="welcomeBtn" style="padding: 0.75rem 1.5rem; background-color: #2563eb; color: #fff; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer;">
            Click Me
        </button>
    </section>
</main>

@include('include.footer')
