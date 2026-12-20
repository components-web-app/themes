import { defineCwaPageData } from '#imports'

export default defineCwaPageData({
  name: 'Cheese',
  pluralName: 'Cheeses',
  properties: {
    photo: { label: 'Photo' },
    sign: { label: 'Sign' },
    about: { label: 'About' },
  },
  tabs: [
    {
      label: 'Cheese',
      fields: [
        { field: 'description', kind: 'textarea', label: 'Description' },
        { field: 'origin', kind: 'input', label: 'From' },
        { field: 'milk', kind: 'input', label: 'Milk' },
        { field: 'goodWith', kind: 'input', label: 'Good with' },
      ],
    },
  ],
})
