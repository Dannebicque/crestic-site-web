import { Controller } from '@hotwired/stimulus'

export default class extends Controller {
  static targets = ['listeDocuments', 'uploadForm', 'uploadStatus']
  static values = {
    urlListeDocuments: String,
    urlAddDocument: String
  }

  connect () {
    this._loadDocuments()
  }

  async _loadDocuments () {
    try {
      const response = await fetch(this.urlListeDocumentsValue)
      if (!response.ok) {
        throw new Error('La liste des documents ne peut pas être chargée.')
      }
      this.listeDocumentsTarget.innerHTML = await response.text()
    } catch (error) {
      this._showStatus(error.message || 'La liste des documents ne peut pas être chargée.', 'danger')
    }
  }

  async deleteDocument (event) {
    event.preventDefault()

    if (!confirm('Voulez-vous vraiment supprimer ce document ?')) {
      return
    }

    try {
      const response = await fetch(event.currentTarget.href, { method: 'DELETE' })
      const result = await this._readResponse(response)
      if (!response.ok) {
        throw new Error(result.error || 'Le document n’a pas pu être supprimé.')
      }
      this._showStatus('Le document a été supprimé.', 'success')
      await this._loadDocuments()
    } catch (error) {
      this._showStatus(error.message || 'Le document n’a pas pu être supprimé.', 'danger')
    }
  }

  async addDocument (event) {
    event.preventDefault()
    const fileInput = this.uploadFormTarget.querySelector('input[type="file"]')
    const file = fileInput?.files?.[0]
    if (!file) {
      this._showStatus('Sélectionnez un fichier avant de lancer le transfert.', 'danger')
      return
    }

    const button = this.uploadFormTarget.querySelector('[type="submit"]')
    const originalLabel = button?.textContent
    if (button) {
      button.disabled = true
      button.textContent = 'Envoi en cours…'
    }

    try {
      const form = new FormData()
      form.append('document', file, file.name)
      const response = await fetch(this.urlAddDocumentValue, { method: 'POST', body: form })
      const result = await this._readResponse(response)
      if (!response.ok) {
        throw new Error(result.error || 'Le document n’a pas pu être envoyé.')
      }

      this.uploadFormTarget.reset()
      this._showStatus(result.message || 'Le document a été ajouté.', 'success')
      await this._loadDocuments()
    } catch (error) {
      this._showStatus(error.message || 'Le document n’a pas pu être envoyé.', 'danger')
    } finally {
      if (button) {
        button.disabled = false
        button.textContent = originalLabel
      }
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
    this.uploadStatusTarget.textContent = message
    this.uploadStatusTarget.className = `alert alert-${type} mt-2`
    this.uploadStatusTarget.hidden = false
  }
}
