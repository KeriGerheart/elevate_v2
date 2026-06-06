<?php 
/* Template Name: Dev Component Template  */
?>

<?php get_header(); ?>

<?php require(get_template_directory() . '/includes/hero.php');?>

<main class="bg-white mx-auto max-w-7xl py-12 px-6">
  <div class="mx-auto max-w-1xl text-base leading-7 text-gray-700">
  <section class="py-5">
		<p class="text-2xl pb-5 text-secondary">Typography</p>
		<hr class="pb-4" />
		<h1 class="text-6xl font-bold py-2 text-secondary">h1. This is an H1 heading</h1>
		<h2 class="text-5xl font-bold py-2 text-secondary">h2. This is an H2 heading</h2>
		<h3 class="text-4xl font-bold py-2 text-secondary">h3. This is an H3 heading</h3>
		<h4 class="text-3xl font-bold py-2 text-secondary">h4. This is an H4 heading</h4>
		<h5 class="text-2xl font-bold py-2 text-secondary">h5. This is an H5 heading</h5>
		<h6 class="text-1xl font-bold py-2 text-secondary">h6. This is an H6 heading</h6>
		<p class="pb-6 text-secondary">Standard paragraph text morbi nisi mi, feugiat id efficitur vitae, <a class="text-primary" href="#">laoreet non sem</a>. Aliquam condimentum suscipit mollis. Nulla a accumsan diam. Nullam eget dolor non eros tristique pulvinar. Aenean varius nisi erat, at vestibulum velit viverra a. Sed hendrerit dignissim pharetra. Nam <a class="text-primary" href="#">euismod eget turpis</a> hendrerit vestibulum. Nullam sagittis, eros sit amet laoreet molestie, massa erat sollicitudin felis, eu aliquam tellus felis eu ligula. Vestibulum eu elit a nunc aliquam aliquet. Proin risus elit, volutpat at neque et, posuere lobortis dui. Sed suscipit lobortis velit, et feugiat eros laoreet eget.</p>
		<p class="pb-6 text-secondary">Integer at pretium purus. Quisque venenatis laoreet velit, non vehicula dui hendrerit vel. Sed facilisis neque id risus commodo volutpat. Nam imperdiet tellus at leo condimentum, ut fermentum ante rhoncus. Nunc sit amet dolor commodo mauris lacinia porttitor. Aenean eget neque a risus laoreet vehicula a sed lorem. Donec ornare feugiat interdum. Quisque commodo enim non ex blandit, non consequat elit accumsan. Ut lobortis a neque sed fermentum.</p>
		<p class="pb-6 text-secondary">Aliquam erat volutpat. Sed in nisi vitae est tincidunt tincidunt sit amet vitae lorem. In vestibulum arcu est, porttitor elementum urna cursus sit amet. Mauris condimentum auctor augue, at aliquet massa volutpat at. Curabitur sed neque placerat, molestie erat sit amet, facilisis sem. Cras tristique nec lectus ut venenatis. Vivamus faucibus id est eu imperdiet. Ut a turpis sit amet justo placerat accumsan id eu velit. Fusce maximus quis mauris et consequat. Duis suscipit justo nunc, a porttitor erat mattis id. Nullam nec convallis justo. Quisque luctus at est in egestas. Maecenas sit amet massa volutpat, faucibus ligula nec, rhoncus metus. Duis erat lacus, tincidunt ac quam sed, condimentum efficitur ipsum. Maecenas ultricies gravida varius.</p>
		<p class="pb-3 text-secondary">You can use the mark tag to <mark>highlight</mark> text.</p>
		<p class="pb-3 text-secondary"><del>This line of text is meant to be treated as deleted text.</del></p>
		<p class="pb-3 text-secondary"><s>This line of text is meant to be treated as no longer accurate.</s></p>
		<p class="pb-3 text-secondary"><ins>This line of text is meant to be treated as an addition to the document.</ins></p>
		<p class="pb-3 text-secondary"><u>This line of text will render as underlined</u></p>
		<p class="pb-3 text-secondary"><small>This line of text is meant to be treated as fine print.</small></p>
		<p class="pb-3 text-secondary"><strong>This line rendered as bold text.</strong></p>
		<p class="pb-6 text-secondary"><em>This line rendered as italicized text.</em></p>
		<p class="pb-6 text-secondary">Lead paragraph text integer at pretium purus. Quisque venenatis laoreet velit, non vehicula dui hendrerit vel. Sed facilisis neque id risus commodo volutpat. Nam imperdiet tellus at leo condimentum, ut fermentum ante rhoncus. Nunc sit amet dolor commodo mauris lacinia porttitor. Aenean eget neque a risus laoreet vehicula a sed lorem. Donec ornare feugiat interdum. Quisque commodo enim non ex blandit, non consequat elit accumsan. Ut lobortis a neque sed fermentum.</p>
		<div class="flex flex-col md:flex-row">
			<ul class="list-disc list-inside basis-2/4 text-secondary">
				<li>Unordered list items Lorem ipsum dolor sit amet</li>
				<li>Consectetur adipiscing elit</li>
				<li>Integer molestie lorem at massa</li>
				<li>Facilisis in pretium nisl aliquet</li>
				<li>Nulla volutpat aliquam velit
				<ul class="pl-5 space-y-1 list-disc list-inside">
					<li>Nested unordered list items Phasellus iaculis neque</li>
					<li>Purus sodales ultricies</li>
					<li>Vestibulum laoreet porttitor sem</li>
					<li>Ac tristique libero volutpat at</li>
				</ul>
				</li>
				<li>Faucibus porta lacus fringilla vel</li>
				<li>Aenean sit amet erat nunc</li>
				<li>Eget porttitor lorem</li>
			</ul>				
			<ol class="list-decimal list-inside basis-2/4 text-secondary">
				<li>Ordered list items Lorem ipsum dolor sit amet</li>
				<li>Consectetur adipiscing elit</li>
				<li>Integer molestie lorem at massa</li>
				<li>Facilisis in pretium nisl aliquet</li>
				<li>Nulla volutpat aliquam velit
				<ol class="pl-5 space-y-1 list-decimal list-inside">
					<li>Nested Ordered list items Phasellus iaculis neque</li>
					<li>Purus sodales ultricies</li>
					<li>Vestibulum laoreet porttitor sem</li>
					<li>Ac tristique libero volutpat at</li>
				</ol>
				</li>
				<li>Faucibus porta lacus fringilla vel</li>
				<li>Aenean sit amet erat nunc</li>
				<li>Eget porttitor lorem</li>
			</ol>
		</div>
</section>

<section class="py-5">
	<div class="container">
	<p class="text-2xl pb-5 text-secondary">Buttons</p>
		<hr class="pb-4" />

		<button type="button" class="ease-in-out duration-300 text-white bg-primary hover:bg-secondary focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-1xl px-5 py-2.5 mb-2 focus:outline-none">Primary Button</button>
			
		<button type="button" class="ease-in-out duration-300 text-white border border-secondary bg-secondary hover:bg-transparent hover:text-secondary focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-1xl px-5 py-2.5 mb-2 focus:outline-none">Secondary Button</button>

		<button type="button" class="ease-in-out duration-300 text-primary border-primary border hover:bg-primary hover:text-white focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-1xl px-5 py-2.5 mb-2 focus:outline-none">Primary Ghost Button</button>			

		<button type="button" class="ease-in-out duration-300 text-secondary border-secondary border hover:bg-secondary hover:text-white focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-1xl px-5 py-2.5 mb-2 focus:outline-none">Primary Ghost Button</button>			
		
	</div>
</section>

<section class="py-5">	

<p class="text-2xl pb-5 text-secondary">Forms</p>
		<hr class="pb-4" />
<!--
  This example requires some changes to your config:
  
  ```
  // tailwind.config.js
  module.exports = {
    // ...
    plugins: [
      // ...
      require('@tailwindcss/forms'),
    ],
  }
  ```
-->
<div>
  <div class="md:grid md:grid-cols-1 md:gap-6">
    <div class="mt-5 md:col-span-1 md:mt-0">
      <form action="#" method="POST">
        <div class="sm:overflow-hidden sm:rounded-md">
          <div class="space-y-6 bg-white px-4 py-5 sm:p-6">
            <div class="grid grid-cols-3 gap-6">
              <div class="col-span-3 sm:col-span-2">
                <label for="company-website" class="block text-sm font-medium leading-6 text-gray-900">Website</label>
                <div class="mt-2 flex rounded-md shadow-sm">
                  <span class="inline-flex items-center rounded-l-md border border-r-0 border-gray-300 px-3 text-gray-500 sm:text-sm">http://</span>
                  <input type="text" name="company-website" id="company-website" class="block w-full flex-1 rounded-none rounded-r-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6" placeholder="www.example.com">
                </div>
              </div>
            </div>

            <div>
              <label for="about" class="block text-sm font-medium leading-6 text-gray-900">About</label>
              <div class="mt-2">
                <textarea id="about" name="about" rows="3" class="mt-1 block w-full rounded-md border-0 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:py-1.5 sm:text-sm sm:leading-6" placeholder="you@example.com"></textarea>
              </div>
              <p class="mt-2 text-sm text-gray-500">Brief description for your profile. URLs are hyperlinked.</p>
            </div>

            <div>
              <label class="block text-sm font-medium leading-6 text-gray-900">Photo</label>
              <div class="mt-2 flex items-center">
                <span class="inline-block h-12 w-12 overflow-hidden rounded-full bg-gray-100">
                  <svg class="h-full w-full text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                  </svg>
                </span>
                <button type="button" class="ml-5 rounded-md border border-gray-300 bg-white py-1.5 px-2.5 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-50">Change</button>
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium leading-6 text-gray-900">Cover photo</label>
              <div class="mt-2 flex justify-center rounded-md border-2 border-dashed border-gray-300 px-6 pt-5 pb-6">
                <div class="space-y-1 text-center">
                  <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  <div class="flex text-sm text-gray-600">
                    <label for="file-upload" class="relative cursor-pointer rounded-md bg-white font-medium text-primary focus-within:outline-none focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 hover:text-secondary">
                      <span>Upload a file</span>
                      <input id="file-upload" name="file-upload" type="file" class="sr-only">
                    </label>
                    <p class="pl-1">or drag and drop</p>
                  </div>
                  <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB</p>
                </div>
              </div>
            </div>
          </div>
          <div class="bg-gray-50 px-4 py-3 text-right sm:px-6">
            <button type="submit" class="ease-in-out duration-300 inline-flex justify-center rounded-md bg-primary py-2 px-3 text-sm font-semibold text-white shadow-sm hover:bg-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Save</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

</section>

<section class="py-5">

<p class="text-2xl pb-5 text-secondary">Cards</p>
		<hr class="pb-4" />
		<div class="flex flex-col md:flex-row">

		<div class="mx-4 bg-white border border-gray-200 rounded-lg">
			<a href="#">
				<img class="rounded-t-lg" src="https://via.placeholder.com/800x450" alt="" />
			</a>
			<div class="p-5">
				<a href="#">
					<h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Lorem ipsum dolor sit amet consectetur adipisicing elit</h5>
				</a>
				<p class="mb-3 font-normal text-secondary">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugit, voluptatibus rem. Doloremque tenetur velit tempora aut deserunt nobis aliquam quisquam.</p>
				<a href="#" class="ease-in-out duration-300 inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-primary rounded-lg hover:bg-secondary focus:ring-4 focus:outline-none focus:ring-blue-300">
					Read more
					<svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
				</a>
			</div>
		</div>


		<div class="mx-4 bg-white border border-gray-200 rounded-lg">
			<a href="#">
				<img class="rounded-t-lg" src="https://via.placeholder.com/800x450" alt="" />
			</a>
			<div class="p-5">
				<a href="#">
					<h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Lorem ipsum dolor sit amet consectetur adipisicing elit</h5>
				</a>
				<p class="mb-3 font-normal text-secondary">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugit, voluptatibus rem. Doloremque tenetur velit tempora aut deserunt nobis aliquam quisquam.</p>
				<a href="#" class="ease-in-out duration-300 inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-primary rounded-lg hover:bg-secondary focus:ring-4 focus:outline-none focus:ring-blue-300">
					Read more
					<svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
				</a>
			</div>
		</div>


		<div class="mx-4 bg-white border border-gray-200 rounded-lg">
			<a href="#">
				<img class="rounded-t-lg" src="https://via.placeholder.com/800x450" alt="" />
			</a>
			<div class="p-5">
				<a href="#">
					<h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Lorem ipsum dolor sit amet consectetur adipisicing elit</h5>
				</a>
				<p class="mb-3 font-normal text-secondary">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugit, voluptatibus rem. Doloremque tenetur velit tempora aut deserunt nobis aliquam quisquam.</p>
				<a href="#" class="ease-in-out duration-300 inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-primary rounded-lg hover:bg-secondary focus:ring-4 focus:outline-none focus:ring-blue-300">
					Read more
					<svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
				</a>
			</div>
		</div>

		</div>
</section>

<section class="py-5">
<p class="text-2xl pb-5 text-secondary">Slick</p>
		<hr class="pb-4" />
		<div class="row slick-carousel">

		<div class="mx-4 bg-white border border-gray-200 rounded-lg">
			<a href="#">
				<img class="rounded-t-lg" src="https://via.placeholder.com/800x450" alt="" />
			</a>
			<div class="p-5">
				<a href="#">
					<h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Lorem ipsum dolor sit amet consectetur adipisicing elit</h5>
				</a>
				<p class="mb-3 font-normal text-secondary">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugit, voluptatibus rem. Doloremque tenetur velit tempora aut deserunt nobis aliquam quisquam.</p>
				<a href="#" class="ease-in-out duration-300 inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-primary rounded-lg hover:bg-secondary focus:ring-4 focus:outline-none focus:ring-blue-300">
					Read more
					<svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
				</a>
			</div>
		</div>

		<div class="mx-4 bg-white border border-gray-200 rounded-lg">
			<a href="#">
				<img class="rounded-t-lg" src="https://via.placeholder.com/800x450" alt="" />
			</a>
			<div class="p-5">
				<a href="#">
					<h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Lorem ipsum dolor sit amet consectetur adipisicing elit</h5>
				</a>
				<p class="mb-3 font-normal text-secondary">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugit, voluptatibus rem. Doloremque tenetur velit tempora aut deserunt nobis aliquam quisquam.</p>
				<a href="#" class="ease-in-out duration-300 inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-primary rounded-lg hover:bg-secondary focus:ring-4 focus:outline-none focus:ring-blue-300">
					Read more
					<svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
				</a>
			</div>
		</div>

		<div class="mx-4 bg-white border border-gray-200 rounded-lg">
			<a href="#">
				<img class="rounded-t-lg" src="https://via.placeholder.com/800x450" alt="" />
			</a>
			<div class="p-5">
				<a href="#">
					<h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Lorem ipsum dolor sit amet consectetur adipisicing elit</h5>
				</a>
				<p class="mb-3 font-normal text-secondary">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugit, voluptatibus rem. Doloremque tenetur velit tempora aut deserunt nobis aliquam quisquam.</p>
				<a href="#" class="ease-in-out duration-300 inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-primary rounded-lg hover:bg-secondary focus:ring-4 focus:outline-none focus:ring-blue-300">
					Read more
					<svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
				</a>
			</div>
		</div>

		<div class="mx-4 bg-white border border-gray-200 rounded-lg">
			<a href="#">
				<img class="rounded-t-lg" src="https://via.placeholder.com/800x450" alt="" />
			</a>
			<div class="p-5">
				<a href="#">
					<h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Lorem ipsum dolor sit amet consectetur adipisicing elit</h5>
				</a>
				<p class="mb-3 font-normal text-secondary">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugit, voluptatibus rem. Doloremque tenetur velit tempora aut deserunt nobis aliquam quisquam.</p>
				<a href="#" class="ease-in-out duration-300 inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-primary rounded-lg hover:bg-secondary focus:ring-4 focus:outline-none focus:ring-blue-300">
					Read more
					<svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
				</a>
			</div>
		</div>

		<div class="mx-4 bg-white border border-gray-200 rounded-lg">
			<a href="#">
				<img class="rounded-t-lg" src="https://via.placeholder.com/800x450" alt="" />
			</a>
			<div class="p-5">
				<a href="#">
					<h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Lorem ipsum dolor sit amet consectetur adipisicing elit</h5>
				</a>
				<p class="mb-3 font-normal text-secondary">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugit, voluptatibus rem. Doloremque tenetur velit tempora aut deserunt nobis aliquam quisquam.</p>
				<a href="#" class="ease-in-out duration-300 inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-primary rounded-lg hover:bg-secondary focus:ring-4 focus:outline-none focus:ring-blue-300">
					Read more
					<svg aria-hidden="true" class="w-4 h-4 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
				</a>
			</div>
		</div>
	
		</div>	
</section>

</div>
</main>

<?php get_footer(); ?>

