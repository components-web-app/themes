/** The player's URL for a YouTube or Vimeo link, built from the video's ID. Video.php accepts the same links. */
export function videoEmbedUrl(url = '') {
  const youtube = /^https:\/\/(?:(?:www\.|m\.)?youtube\.com\/(?:watch\?(?:\S+&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([\w-]{11})(?:[/?&#]\S*)?$/.exec(url)
  if (youtube) {
    return `https://www.youtube-nocookie.com/embed/${youtube[1]}?autoplay=1`
  }
  const vimeo = /^https:\/\/(?:(?:www\.)?vimeo\.com|player\.vimeo\.com\/video)\/(\d+)(?:(?:\/|\?(?:\S+&)?h=)([\da-f]+)\b)?(?:[/?&#]\S*)?$/.exec(url)
  // An unlisted Vimeo video only plays with the code in its link.
  return vimeo ? `https://player.vimeo.com/video/${vimeo[1]}?autoplay=1&dnt=1${vimeo[2] ? `&h=${vimeo[2]}` : ''}` : undefined
}
