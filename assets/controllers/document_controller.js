import { Controller } from '@hotwired/stimulus'

export default class extends Controller {
  static targets = ['documents', 'categories', 'status']
  static values = {
    url: String,
    urlCategories: String
  }

  connect () {
    this._loadCategories()
  }

  add_categorie (event) {
    event.preventDefault()
    const html = `<input type="text" name="categorie" maxlength="150" class="form-control" placeholder="Ajouter une catégorie">
<button data-action="click->document#save_categorie" class="btn btn-primary mt-1" data-parent="${event.params.parent}">Ajouter</button>`
    this.categoriesTarget.insertAdjacentHTML('beforeend', html)
  }

  async save_categorie (event) {
    event.preventDefault()
    const input = event.currentTarget.previousElementSibling
    if (!input?.value.trim()) {
      this._showStatus('Saisissez un nom de rubrique.', 'danger')
      return
    }

    const form = new FormData()
    form.append('categorie', input.value.trim())
    form.append('parent', event.currentTarget.dataset.parent)
    try {
      const response = await fetch(this.urlCategoriesValue, { method: 'POST', body: form })
      if (!response.ok) {
        const result = await this._readResponse(response)
        throw new Error(result.error || 'La rubrique n’a pas pu être créée.')
      }
      this.categoriesTarget.innerHTML = await response.text()
      this._showStatus('La rubrique a été créée.', 'success')
    } catch (error) {
      this._showStatus(error.message || 'La rubrique n’a pas pu être créée.', 'danger')
    }
  }

  async changeCategorie (event) {
    event.preventDefault()
    try {
      const url = new URL(this.urlValue, window.location.origin)
      url.searchParams.set('categorie', event.params.id)
      const response = await fetch(url)
      if (!response.ok) {
        throw new Error('Le contenu de cette rubrique ne peut pas être chargé.')
      }
      this.documentsTarget.innerHTML = await response.text()
      this._clearStatus()
    } catch (error) {
      this._showStatus(error.message || 'Le contenu de cette rubrique ne peut pas être chargé.', 'danger')
    }
  }

  async _loadCategories () {
    try {
      const response = await fetch(this.urlCategoriesValue)
      if (!response.ok) {
        throw new Error('Les rubriques ne peuvent pas être chargées.')
      }
      this.categoriesTarget.innerHTML = await response.text()
    } catch (error) {
      this._showStatus(error.message || 'Les rubriques ne peuvent pas être chargées.', 'danger')
    }
  }

  async deleteCategorie (event) {
    event.preventDefault()
    if (!confirm('Voulez-vous vraiment supprimer cette rubrique ?')) {
      return
    }

    try {
      const response = await fetch(event.currentTarget.href, { method: 'DELETE' })
      const result = await this._readResponse(response)
      if (!response.ok) {
        throw new Error(result.error || 'La rubrique n’a pas pu être supprimée.')
      }
      await this._loadCategories()
      this.documentsTarget.innerHTML = '<div class="alert alert-info">Choisir une rubrique dans le menu</div>'
      this._showStatus('La rubrique a été supprimée.', 'success')
    } catch (error) {
      this._showStatus(error.message || 'La rubrique n’a pas pu être supprimée.', 'danger')
    }
  }

  async _readResponse (response) {
    try {
      return await response.json()
    } catch {
      return {}
    }
  }

  _showStatus (message, type) {
    this.statusTarget.textContent = message
    this.statusTarget.className = `alert alert-${type}`
    this.statusTarget.hidden = false
  }

  _clearStatus () {
    this.statusTarget.textContent = ''
    this.statusTarget.hidden = true
  }
}
