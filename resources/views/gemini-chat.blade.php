<x-app-layout>

  @section('content')
    <div class="min-h-screen bg-gradient-to-br from-purple-50 via-blue-50 to-indigo-100 py-12 px-4 sm:px-6 lg:px-8">
      <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12">
          <div class="flex items-center justify-center mb-4">
            <svg class="w-12 h-12 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
          </div>
          <h1 class="text-4xl font-bold text-gray-900 mb-2">Gemini AI Assistant</h1>
          <p class="text-lg text-gray-600">Ask anything and get instant AI-powered responses</p>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
          <!-- Form Section -->
          <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-8 sm:p-10">
            <form id="geminiForm" class="space-y-6">
              @csrf

              <div>
                <label for="prompt" class="block text-sm font-semibold text-white mb-3">
                  Your Prompt
                </label>
                <textarea id="prompt" name="prompt" rows="5" placeholder="Enter your prompt here... Ask anything you want!"
                  class="w-full px-4 py-3 rounded-lg border-2 border-transparent focus:border-white focus:outline-none text-gray-900 placeholder-gray-500 resize-none transition-all duration-300 shadow-md"
                  required></textarea>
                <p class="mt-2 text-sm text-indigo-100">Maximum 2000 characters</p>
              </div>

              <div class="flex gap-3">
                <button type="submit" id="submitBtn"
                  class="flex-1 bg-white text-indigo-600 font-bold py-3 px-6 rounded-lg hover:bg-gray-50 transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                  </svg>
                  <span>Send Prompt</span>
                </button>
                <button type="reset"
                  class="bg-white bg-opacity-20 text-white font-bold py-3 px-6 rounded-lg hover:bg-opacity-30 transition-all duration-300 shadow-md">
                  Clear
                </button>
              </div>

              <!-- Loading Spinner -->
              <div id="loadingSpinner" class="hidden flex items-center justify-center gap-2 text-white">
                <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Processing your request...</span>
              </div>
            </form>
          </div>

          <!-- Response Section -->
          <div id="responseSection" class="hidden p-8 sm:p-10 bg-gray-50">
            <!-- Prompt Display -->
            <div class="mb-8">
              <div class="flex items-start gap-3">
                <div class="flex-shrink-0">
                  <div class="flex items-center justify-center h-10 w-10 rounded-lg bg-blue-100">
                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.3-6.7l2.4-2.4" />
                    </svg>
                  </div>
                </div>
                <div class="flex-1">
                  <p class="text-sm font-semibold text-gray-600 mb-2">Your Prompt</p>
                  <p id="promptDisplay" class="text-gray-800 text-base leading-relaxed bg-white rounded-lg p-4 border-l-4 border-blue-500"></p>
                </div>
              </div>
            </div>

            <div class="h-px bg-gray-300 my-8"></div>

            <!-- Response Display -->
            <div>
              <div class="flex items-start gap-3">
                <div class="flex-shrink-0">
                  <div class="flex items-center justify-center h-10 w-10 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                  </div>
                </div>
                <div class="flex-1">
                  <p class="text-sm font-semibold text-gray-600 mb-2">Gemini Response</p>
                  <div id="responseDisplay"
                    class="text-gray-800 text-base leading-relaxed bg-white rounded-lg p-4 border-l-4 border-indigo-500 max-h-96 overflow-y-auto"></div>
                </div>
              </div>
            </div>

            <!-- Copy Button -->
            <div class="mt-6 flex gap-2">
              <button id="copyBtn"
                class="flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold py-2 px-4 rounded-lg hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                Copy Response
              </button>
              <button id="newChatBtn"
                class="flex items-center gap-2 bg-gray-200 text-gray-800 font-semibold py-2 px-4 rounded-lg hover:bg-gray-300 transition-all duration-300">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                New Chat
              </button>
            </div>
          </div>

          <!-- Error Section -->
          <div id="errorSection" class="hidden p-8 sm:p-10 bg-red-50">
            <div class="flex items-start gap-3">
              <div class="flex-shrink-0">
                <svg class="h-6 w-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4v2m0-10a8 8 0 110 16 8 8 0 010-16zm0 12a2 2 0 100-4 2 2 0 000 4z" />
                </svg>
              </div>
              <div>
                <h3 class="text-sm font-medium text-red-800">Error</h3>
                <p id="errorMessage" class="mt-2 text-sm text-red-700"></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
      document.getElementById('geminiForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        const prompt = document.getElementById('prompt').value;
        const submitBtn = document.getElementById('submitBtn');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const responseSection = document.getElementById('responseSection');
        const errorSection = document.getElementById('errorSection');

        // Show loading state
        submitBtn.disabled = true;
        loadingSpinner.classList.remove('hidden');
        responseSection.classList.add('hidden');
        errorSection.classList.add('hidden');

        try {
          const response = await fetch('{{ route('gemini.chat') }}', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
            },
            body: JSON.stringify({
              prompt: prompt
            })
          });

          const data = await response.json();

          if (!response.ok) {
            throw new Error(data.message || 'An error occurred');
          }

          // Display response
          document.getElementById('promptDisplay').textContent = data.prompt;
          document.getElementById('responseDisplay').textContent = data.response;

          responseSection.classList.remove('hidden');
          errorSection.classList.add('hidden');

        } catch (error) {
          document.getElementById('errorMessage').textContent = error.message || 'Failed to get response. Please try again.';
          errorSection.classList.remove('hidden');
          responseSection.classList.add('hidden');
        } finally {
          submitBtn.disabled = false;
          loadingSpinner.classList.add('hidden');
        }
      });

      // Copy button functionality
      document.getElementById('copyBtn').addEventListener('click', () => {
        const responseText = document.getElementById('responseDisplay').textContent;
        navigator.clipboard.writeText(responseText).then(() => {
          const btn = document.getElementById('copyBtn');
          const originalText = btn.innerHTML;
          btn.innerHTML =
            '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>Copied!';
          setTimeout(() => {
            btn.innerHTML = originalText;
          }, 2000);
        });
      });

      // New chat button
      document.getElementById('newChatBtn').addEventListener('click', () => {
        document.getElementById('geminiForm').reset();
        document.getElementById('responseSection').classList.add('hidden');
        document.getElementById('errorSection').classList.add('hidden');
        document.getElementById('prompt').focus();
      });
    </script>
  </x-app-layout>
