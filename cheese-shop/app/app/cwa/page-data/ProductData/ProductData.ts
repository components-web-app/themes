import { defineCwaPageData } from '#imports'

export default defineCwaPageData({
  name: 'Cheese',
  pluralName: 'Cheeses',
  properties: {
    photo: { label: 'Photo' },
    sign: { label: 'Sign' },
  },
  tabs: [
    { label: 'Cheese', fields: [{ field: 'description', kind: 'textarea', label: 'Description' }] },
  ],
})
