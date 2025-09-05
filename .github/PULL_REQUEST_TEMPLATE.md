name: Pull Request Template
description: Template for pull requests
body:
  - type: markdown
    attributes:
      value: |
        ## Pull Request Template
        
        Please fill out this template to help us review your pull request.

  - type: textarea
    id: description
    attributes:
      label: Description
      description: Describe your changes in detail
      placeholder: |
        Please include a summary of the change and which issue is fixed.
        Please also include relevant motivation and context.
        List any dependencies that are required for this change.
    validations:
      required: true

  - type: dropdown
    id: type
    attributes:
      label: Type of Change
      description: What type of change is this?
      options:
        - Bug fix (non-breaking change which fixes an issue)
        - New feature (non-breaking change which adds functionality)
        - Breaking change (fix or feature that would cause existing functionality to not work as expected)
        - Documentation update
        - Refactoring
        - Performance improvement
        - Other
    validations:
      required: true

  - type: textarea
    id: testing
    attributes:
      label: Testing
      description: How did you test your changes?
      placeholder: |
        Please describe the tests that you ran to verify your changes.
        Include instructions on how to test the changes if applicable.
    validations:
      required: true

  - type: textarea
    id: checklist
    attributes:
      label: Checklist
      description: Before submitting, please check the following
      value: |
        - [ ] My code follows the project's coding standards
        - [ ] I have performed a self-review of my own code
        - [ ] I have commented my code, particularly in hard-to-understand areas
        - [ ] I have made corresponding changes to the documentation
        - [ ] My changes generate no new warnings
        - [ ] I have added tests that prove my fix is effective or that my feature works
        - [ ] New and existing unit tests pass locally with my changes
        - [ ] I have checked my code and corrected any misspellings

  - type: textarea
    id: issues
    attributes:
      label: Related Issues
      description: Does this pull request fix any open issues?
      placeholder: |
        Closes #123
        Fixes #456
        Related to #789

  - type: textarea
    id: breaking
    attributes:
      label: Breaking Changes
      description: Are there any breaking changes in this PR?
      placeholder: |
        If this is a breaking change, please describe the impact and migration path.

  - type: textarea
    id: additional
    attributes:
      label: Additional Information
      description: Any additional information that reviewers should know
      placeholder: Add any other context about the pull request here.

  - type: checkboxes
    id: terms
    attributes:
      label: Code of Conduct
      description: By submitting this pull request, you agree to follow our Code of Conduct
      options:
        - label: I agree to follow this project's Code of Conduct
          required: true